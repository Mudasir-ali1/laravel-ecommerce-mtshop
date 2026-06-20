<?php


namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function getProducts(){
        $userId = Auth::id();
        $product = Product::where('user_id', $userId)->get();
        return view('user.products.view_products' , compact('product'));
    }

    public function AddProducts(){
        return view('user.products.add_products');
    }

    public function StoreProducts(Request $request){
    $data = $request->validate([
        'user_id' => 'required',
        'name'  => 'required|string|max:255',
        'price' => 'required|numeric',
        'description' => 'nullable|string',
        'product_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ], [
        'name.required'  => 'Product name zaroori hai.',
        'name.string'    => 'Product name sirf text hona chahiye.',
        'name.max'       => 'Product name 255 characters se zyada nahi ho sakta.',
        'price.required' => 'Product price zaroori hai.',
        'price.numeric'  => 'Product price number me honi chahiye.',
        'product_image.image' => 'File image honi chahiye.',
        'product_image.mimes' => 'Image sirf jpg, jpeg ya png format me honi chahiye.',
        'product_image.max'   => 'Image size 2MB se zyada nahi honi chahiye.',
    ]);

    if ($request->hasFile('product_image')) {
        $file = $request->file('product_image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('products', $filename, 'public');
        $data['product_image'] = 'products/' . $filename;
    }

    Product::create($data);

    // AJAX check — same logic jo pehle samjha tha
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Product added successfully!'
        ]);
    }

    return redirect()->back()->with('success', 'Product added successfully');           
}

    public function viewProducts($id){
        $product = Product::with('user')->findOrFail($id);
        return view('user.products.product_details',compact('product'));
    }

    public function editProducts($id){
        $product = Product::findOrFail($id);
        return view('user.products.edit_product',compact('product'));      
    }

    public function updateProducts(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric',
        'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $product = Product::findOrFail($id);
    $data = $request->only(['name', 'description', 'price']);

    if ($request->hasFile('product_image')) {
        $file = $request->file('product_image');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->storeAs('products', $filename, 'public');
        $data['product_image'] = 'products/' . $filename;

        // Purani file delete karna
        if ($product->product_image && Storage::disk('public')->exists($product->product_image)) {
            Storage::disk('public')->delete($product->product_image);
        }
    }

    $product->update($data);

    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully!'
        ]);
    }

    return redirect()->route('product.view')->with('success', 'Product updated successfully');
}


    public function destroyProducts($id)
    {
        $product = Product::findOrFail($id);

        // Image delete karo
        if ($product->product_image && Storage::disk('public')->exists($product->product_image)) {
            Storage::disk('public')->delete($product->product_image);
        }

        $product->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully!'
            ]);
        }

        return redirect()->route('product.view')->with('success', 'Product deleted successfully');
    } 
    

    // public function importProducts(Request $request)
    // {

    //     $request->validate([
    //         'csv_file' => 'required|file|mimes:csv,txt'
    //     ]);

    // $file = $request->file('csv_file');
    // $handle = fopen($file->getPathname(), 'r');
    // $heading = fgetcsv($handle); // heading row
    // $row = fgetcsv($handle);     // pehli data row
    // dd($heading, $row); // ← Yeh lagao

    //         while (($row = fgetcsv($handle)) !== false) {
    //     Product::create([
    //         'user_id'     => auth()->id(), // logged in user ka id
    //         'name'        => $row[0],      // 1st column
    //         'description' => $row[1] ?? null, // 2nd column
    //         'price'       => $row[2],      // 3rd column
    //     ]);
    // }
    //     fclose($handle);

    //     return redirect()->back()->with('success', 'Products imported successfully!');
    // }
}
// namespace App\Http\Controllers;

// use App\Models\Product;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Storage;

// class ProductController extends Controller
// {
//     public function getProducts(){
//         $userId = Auth::id(); // ya Auth::user()->id
//         $product = Product::where('user_id', $userId)->get();
//         return view('user.products.view_products' , compact('product'));
//     }

//     public function AddProducts(){
//         return view('user.products.add_products');
//     }

//     public function StoreProducts(Request $request){
//         $data = $request->validate([
//             'user_id' => 'required',
//             'name'  => 'required|string|max:255',
//             'price' => 'required|numeric',
//             'description' => 'nullable|string',
//             'product_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
//         ], [
//             'name.required'  => 'Product name zaroori hai.',
//             'name.string'    => 'Product name sirf text hona chahiye.',
//             'name.max'       => 'Product name 255 characters se zyada nahi ho sakta.',
//             'price.required' => 'Product price zaroori hai.',
//             'price.numeric'  => 'Product price number me honi chahiye.',
//             'product_image.image' => 'File image honi chahiye.',
//             'product_image.mimes' => 'Image sirf jpg, jpeg ya png format me honi chahiye.',
//             'product_image.max'   => 'Image size 2MB se zyada nahi honi chahiye.',
//         ]);

//         if ($request->hasFile('product_image')) {
//             $file = $request->file('product_image');
//             $filename = time() . '_' . $file->getClientOriginalName();
//             $path = $file->storeAs('products', $filename, 'public');
//             $data['product_image'] = $path;
//         }
//         Product::create($data);

//         return redirect()->back()->with('success', 'Product added successfully');           
//     }

//     public function viewProducts($id){
//         $product = Product::with('user')->findOrFail($id);
//         return view('user.products.product_details',compact('product'));
//     }

//     public function editProducts($id){
//         $product = Product::findOrFail($id);
//         return view('user.products.edit_product',compact('product'));      
//     }

//     public function updateProducts(Request $request, $id)
//     {
//         $request->validate([
//             'name' => 'required|string|max:255',
//             'description' => 'required|string',
//             'price' => 'required|numeric',
//             'product_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
//         ]);

//         $product = Product::findOrFail($id);
//         $data = $request->only(['name', 'description', 'price']);

//         if ($request->hasFile('product_image')) {
//             $file = $request->file('product_image');
//             $filename = time().'_'.$file->getClientOriginalName();
//             $path = $file->storeAs('products', $filename, 'public');
//             $data['product_image'] = $path;

//             // Delete previous image
//             if ($product->product_image && Storage::disk('public')->exists($product->product_image)) {
//                 Storage::disk('public')->delete($product->product_image);
//             }
//         }

//         $product->update($data);

//         return redirect()->route('product.view')->with('success', 'Product updated successfully');
//     }

//     public function destroyProducts($id)
//     {
//         $product = Product::findOrFail($id);

//         // Delete image if exists
//         if ($product->product_image && Storage::disk('public')->exists($product->product_image)) {
//             Storage::disk('public')->delete($product->product_image);
//         }

//         // Delete product from DB
//         $product->delete();

//         return redirect()->route('product.view')->with('success', 'Product deleted successfully');
//     }

// }
