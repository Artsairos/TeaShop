<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Feedback;
use App\Models\Post;
use App\Models\Slider;
use App\Models\Review;
use App\Models\Promocode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $usersCount = User::count();
        $ordersCount = Order::count();
        $productsCount = Product::count();
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        $topProducts = \App\Models\OrderItem::whereHas('order', function ($query) {
            $query->whereIn('status', ['paid', 'delivered']);
        })
            ->select('product_id', 'product_name')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->with('product')
            ->groupBy('product_id', 'product_name')
            ->orderBy('total_quantity', 'desc')
            ->limit(5)
            ->get();

        $maxQuantity = $topProducts->isNotEmpty() ? $topProducts->first()->total_quantity : 1;

        return view('admin.dashboard', compact('usersCount', 'ordersCount', 'productsCount', 'recentOrders', 'topProducts', 'maxQuantity'));
    }

    public function users()
    {
        $users = User::paginate(20);
        return view('admin.users', compact('users'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'is_admin' => 'boolean',
            'bonus_balance' => 'nullable|integer|min:0',
        ]);

        $user->update($request->all());

        return back()->with('success', 'Пользователь обновлен');
    }

    public function deleteUser(User $user)
    {
        if ($user->id == auth()->id()) {
            return back()->with('error', 'Вы не можете удалить самого себя');
        }
        $user->delete();
        return back()->with('success', 'Пользователь удален');
    }

    public function orders()
    {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrder(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,delivered,cancelled',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        if ($newStatus == 'paid' && $oldStatus != 'paid' && $order->bonus_earned > 0) {
            $user = $order->user;
            $user->addBonus($order->bonus_earned);
        }

        if ($newStatus == 'cancelled' && $oldStatus == 'paid') {
            if ($order->bonus_used > 0) {
                $user = $order->user;
                $user->addBonus($order->bonus_used);
            }
        }

        $order->update([
            'status' => $newStatus,
        ]);

        if ($newStatus == 'cancelled') {
            foreach ($order->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->increment('quantity', $item->quantity);
                }
            }
        }

        return back()->with('success', 'Заказ обновлен');
    }

    public function deleteOrder(Order $order)
    {
        $order->items()->delete();
        $order->delete();
        return back()->with('success', 'Заказ удален');
    }

    public function products()
    {
        $products = Product::with('category')->orderBy('id', 'asc')->get();
        $categories = Category::all();
        return view('admin.products', compact('products', 'categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:products',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'weight' => 'nullable|string|max:50',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'weight' => $request->weight,
            'category_id' => $request->category_id,
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Товар добавлен');
    }

    public function editProduct(Product $product)
    {
        $categories = Category::all();
        return view('admin.products-edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:products,slug,' . $product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'weight' => 'nullable|string|max:50',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'slug' => $request->slug,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'weight' => $request->weight,
            'category_id' => $request->category_id,
        ];

        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path('storage/' . $product->image))) {
                unlink(public_path('storage/' . $product->image));
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = $path;
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Товар обновлен');
    }

    public function deleteProduct(Product $product)
    {
        if ($product->image && file_exists(public_path('storage/' . $product->image))) {
            unlink(public_path('storage/' . $product->image));
        }
        $product->delete();
        return back()->with('success', 'Товар удален');
    }

    public function categories()
    {
        $categories = Category::orderBy('id', 'asc')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'slug', 'description']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categories', 'public');
            $data['image'] = $path;
        }

        Category::create($data);

        return redirect()->route('admin.categories')->with('success', 'Категория добавлена');
    }

    public function editCategory(Category $category)
    {
        return view('admin.categories-edit', compact('category'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['name', 'slug', 'description']);

        if ($request->hasFile('image')) {
            if ($category->image && file_exists(public_path('storage/' . $category->image))) {
                unlink(public_path('storage/' . $category->image));
            }
            $path = $request->file('image')->store('categories', 'public');
            $data['image'] = $path;
        }

        $category->update($data);

        return redirect()->route('admin.categories')->with('success', 'Категория обновлена');
    }

    public function deleteCategory(Category $category)
    {
        if ($category->image && file_exists(public_path('storage/' . $category->image))) {
            unlink(public_path('storage/' . $category->image));
        }
        $category->delete();
        return back()->with('success', 'Категория удалена');
    }

    public function posts()
    {
        $posts = Post::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.posts', compact('posts'));
    }

    public function createPost()
    {
        return view('admin.posts-create');
    }

    public function storePost(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts',
            'short_description' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'is_published' => 'boolean',
        ]);

        $data = [
            'title' => $request->title,
            'slug' => $request->slug,
            'short_description' => $request->short_description,
            'content' => $request->content,
            'is_published' => $request->has('is_published'),
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $data['image'] = $path;
        }

        Post::create($data);

        return redirect()->route('admin.posts')->with('success', 'Статья добавлена');
    }

    public function editPost(Post $post)
    {
        return view('admin.posts-edit', compact('post'));
    }

    public function updatePost(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|unique:posts,slug,' . $post->id,
            'short_description' => 'nullable|string',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $data = [
            'title' => $request->title,
            'slug' => $request->slug,
            'short_description' => $request->short_description,
            'content' => $request->content,
            'is_published' => $request->has('is_published'),
        ];

        if ($request->hasFile('image')) {
            if ($post->image && file_exists(public_path('storage/' . $post->image))) {
                unlink(public_path('storage/' . $post->image));
            }
            $path = $request->file('image')->store('posts', 'public');
            $data['image'] = $path;
        }

        $post->update($data);

        return redirect()->route('admin.posts')->with('success', 'Статья обновлена');
    }

    public function deletePost(Post $post)
    {
        if ($post->image && file_exists(public_path('storage/' . $post->image))) {
            unlink(public_path('storage/' . $post->image));
        }
        $post->delete();
        return back()->with('success', 'Статья удалена');
    }

    public function feedback()
    {
        $feedbacks = Feedback::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.feedback', compact('feedbacks'));
    }

    public function deleteFeedback(Feedback $feedback)
    {
        $feedback->delete();
        return back()->with('success', 'Сообщение удалено');
    }

    public function markFeedbackAsRead(Feedback $feedback)
    {
        $feedback->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function reviews()
    {
            $reviews = Review::with(['user', 'product'])
        ->orderBy('created_at', 'desc')
        ->get();

        $stats = [
            'total' => Review::count(),
            'pending' => Review::where('is_approved', false)->count(),
            'approved' => Review::where('is_approved', true)->count(),
            'average' => Review::avg('rating') ?? 0,
        ];

        return view('admin.reviews', compact('reviews', 'stats'));
    }

    public function toggleReviewStatus(Review $review)
    {
        $review->update(['is_approved' => !$review->is_approved]);
        $status = $review->is_approved ? 'одобрен' : 'скрыт';
        return back()->with('success', "Отзыв {$status}");
    }

    public function deleteReview(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Отзыв удален');
    }

    public function sliders()
    {
        $sliders = Slider::orderBy('sort_order')->get();
        return view('admin.sliders', compact('sliders'));
    }

    public function storeSlider(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $maxSortOrder = Slider::max('sort_order') ?? 0;

        $path = $request->file('image')->store('sliders', 'public');

        Slider::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'image' => $path,
            'sort_order' => $maxSortOrder + 1,
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Слайд добавлен');
    }

    public function updateSlider(Request $request, Slider $slider)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            if ($slider->image && file_exists(public_path('storage/' . $slider->image))) {
                unlink(public_path('storage/' . $slider->image));
            }
            $data['image'] = $request->file('image')->store('sliders', 'public');
        }

        $slider->update($data);

        return back()->with('success', 'Слайд обновлен');
    }

    public function deleteSlider(Slider $slider)
    {
        if ($slider->image && file_exists(public_path('storage/' . $slider->image))) {
            unlink(public_path('storage/' . $slider->image));
        }
        $slider->delete();

        $remainingSliders = Slider::orderBy('sort_order')->get();
        foreach ($remainingSliders as $index => $s) {
            $s->sort_order = $index + 1;
            $s->save();
        }

        return back()->with('success', 'Слайд удален');
    }

    public function moveSliderUp(Slider $slider)
    {
        $prevSlider = Slider::where('sort_order', '<', $slider->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($prevSlider) {
            $tempOrder = $slider->sort_order;
            $slider->sort_order = $prevSlider->sort_order;
            $prevSlider->sort_order = $tempOrder;
            $slider->save();
            $prevSlider->save();
        }

        return back()->with('success', 'Порядок слайдов изменен');
    }

    public function moveSliderDown(Slider $slider)
    {
        $nextSlider = Slider::where('sort_order', '>', $slider->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if ($nextSlider) {
            $tempOrder = $slider->sort_order;
            $slider->sort_order = $nextSlider->sort_order;
            $nextSlider->sort_order = $tempOrder;
            $slider->save();
            $nextSlider->save();
        }

        return back()->with('success', 'Порядок слайдов изменен');
    }

    public function promocodes()
    {
        $promocodes = Promocode::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.promocodes', compact('promocodes'));
    }

    public function storePromocode(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:promocodes',
            'discount' => 'required|integer|min:1|max:10',
            'expires_at' => 'nullable|date|after:today',
        ]);

        Promocode::create([
            'code' => strtoupper($request->code),
            'discount' => $request->discount,
            'expires_at' => $request->expires_at,
            'max_uses' => 999999,
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Промокод добавлен');
    }

    public function updatePromocode(Request $request, Promocode $promocode)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:promocodes,code,' . $promocode->id,
            'discount' => 'required|integer|min:1|max:10',
            'expires_at' => 'nullable|date',
        ]);

        $promocode->update([
            'code' => strtoupper($request->code),
            'discount' => $request->discount,
            'expires_at' => $request->expires_at,
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Промокод обновлен');
    }

    public function deletePromocode(Promocode $promocode)
    {
        $promocode->delete();
        return back()->with('success', 'Промокод удален');
    }
}
