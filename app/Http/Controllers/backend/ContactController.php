<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Quản lý danh sách Contact';
        $list = Contact::select('email', 'phone', 'name', 'title', 'content', 'reply_id', 'status', 'id', 'user_id')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('backend.contact.index', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    public function trash()
    {
        $title = 'Quản lý xóa Contact';
        $list = Contact::select('email', 'phone', 'name', 'title', 'content', 'reply_id', 'status', 'id', 'user_id')
            ->orderBy('created_at', 'desc')
            ->onlyTrashed()
            ->paginate(15);
        return view('backend.contact.trash', compact('title', 'list'));
    }
    //----------------------------------------------------------------

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $contacts = Contact::select('id', 'name', 'title')->get();
        return view('backend.contact.create', compact('contacts'));
    }
    //----------------------------------------------------------------

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreContactRequest $request)
    {
        // 2. Tạo đối tượng Contact
        $contact = new Contact();

        // 3. Gán dữ liệu
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->title = $request->title;
        $contact->content = $request->content;
        $contact->reply_id = $request->filled('reply_id') ? $request->reply_id : null;
        $contact->status = $request->status;

        $contact->user_id = Auth::id() ?? 1;
        $contact->created_by = Auth::id() ?? 1;
        $contact->created_at = now();

        // 5. Lưu
        $contact->save();

        // 6. Chuyển hướng
        return redirect()->route('contact.index')->with('success', 'Thêm liên hệ thành công!');
    }
    //----------------------------------------------------------------

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $contact = Contact::find($id);
        if ($contact == null) {
            return redirect()->route('contact.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        return view('backend.contact.show', compact('contact'));
    }
    //----------------------------------------------------------------

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $contact = Contact::find($id);
        if ($contact == null) {
            return redirect()->route('contact.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $contacts = Contact::select('id', 'name', 'title')->get();
        return view('backend.contact.edit', compact('contacts', 'contact'));
    }
    //----------------------------------------------------------------

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $contact = Contact::find($id);
        if ($contact == null) {
            return redirect()->route('contact.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->phone = $request->phone;
        $contact->title = $request->title;
        $contact->content = $request->content;
        $contact->reply_id = $request->filled('reply_id') ? $request->reply_id : null;
        $contact->status = $request->status;

        $contact->user_id = Auth::id() ?? 1;
        $contact->created_by = Auth::id() ?? 1;
        $contact->created_at = now();

        $contact->save();

        return redirect()->route('contact.index')->with('success', 'Cập nhật danh mục thành công !');
    }
    //----------------------------------------------------------------

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $contact = Contact::onlyTrashed()->find($id);
        if ($contact == null) {
            return redirect()->route('contact.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        //xoa anh cu
        $contact->forceDelete();
        return redirect()->route('contact.trash')->with('success', 'Xóa vĩnh viễn thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function stastus(string $id)
    {
        $contact = Contact::find($id);
        if ($contact == null) {
            return redirect()->route('contact.index')->with('error', 'Mẫu tin không tồn tại !');
        }

        $contact->created_by = Auth::id() ?? 1;
        $contact->created_at = now();
        $contact->status = ($contact->status == 1) ? 0 : 1;
        $contact->save();

        return redirect()->route('contact.index')->with('success', 'Cập nhật trạng thái thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function delete(string $id)
    {
        $contact = Contact::find($id);
        if ($contact == null) {
            return redirect()->route('contact.index')->with('error', 'Mẫu tin không tồn tại !');
        }
        $contact->delete();
        return redirect()->route('contact.index')->with('success', 'Xóa thành công');
    }
    //---------------------------------------------------------------------------------------------------------------
    public function restore(string $id)
    {
        $contact = Contact::onlyTrashed()->find($id);
        if ($contact == null) {
            return redirect()->route('contact.trash')->with('error', 'Mẫu tin không tồn tại !');
        }
        $contact->restore();
        return redirect()->route('contact.trash')->with('success', 'Khôi phục thành công');
    }
}
