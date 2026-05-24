<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RequestUser;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\Paginator;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // 1. Khởi tạo query
        $query = User::query();

        // 2. Xử lý TÌM KIẾM (theo tên, email hoặc số điện thoại)
        if ($request->has('keyword') && $request->keyword != '') {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('so_dien_thoai', 'like', "%{$keyword}%");
            });
        }

        // 3. Xử lý LỌC TRẠNG THÁI
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // 4. Xử lý LỌC VAI TRÒ
        if ($request->has('role') && $request->role != '') {
            $query->where('id_vai_tro', $request->role);
        }

        // 5. Lấy dữ liệu và Phân trang
        $users = $query->latest()->paginate(5);

        return view('admin.users.index', compact('users'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(RequestUser $request)
    {
        return $this->insertOrUpdate($request);
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RequestUser $request, $id)
    {
        // Gọi hàm chung để xử lý cập nhật
        return $this->insertOrUpdate($request, $id);
    }
    /**
     * Remove the specified resource from storage.
     *
     */
    public function destroy(string $id)
    {
        return $this->deleteUser($id);
    }
    /**
     * Hàm xử lý Thêm hoặc Sửa
     *
     */
    private function insertOrUpdate(RequestUser $request, $id = null)
    {
        try {
            $user = $id ? User::findOrFail($id) : new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->so_dien_thoai = $request->so_dien_thoai;
            $user->dia_chi = $request->dia_chi;
            $user->id_vai_tro = $request->id_vai_tro;

            // ✅ SỬA LẠI PHẦN XỬ LÝ STATUS
            if ($id) {
                // Khi EDIT: Chỉ cập nhật nếu có gửi status trong request
                if ($request->has('status')) {
                    $user->status = $request->status;
                }
                // Nếu không có trong request thì GIỮ NGUYÊN giá trị cũ
            } else {
                // Khi CREATE: Mặc định là 1 (hoạt động)
                $user->status = $request->status ?? 1;
            }

            $user->ngay_sinh = $request->ngay_sinh;
            $user->gioi_tinh = $request->gioi_tinh ?? ($user->gioi_tinh ?? 1);

            if (!$id) {
                $user->password = Hash::make($request->password);
            } else {
                if ($request->filled('password')) {
                    $user->password = Hash::make($request->password);
                }
            }

            $user->save();

            $message = $id ? 'Cập nhật thành viên thành công!' : 'Thêm thành viên mới thành công!';

            return redirect()->route('admin.users.index')->with('success', $message);
        } catch (\Exception $exception) {
            Log::error('User Error: ' . $exception->getMessage());
            return back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra: ' . $exception->getMessage());
        }
    }

    private function deleteUser($id)
    {
        try {
            if (auth()->id() == $id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Bạn không thể xóa chính tài khoản mình đang đăng nhập!',
                ]);
            }

            $user = User::find($id);
            if (!$user) {
                return response()->json(['status' => 'error', 'message' => 'User không tồn tại'], 404);
            }

            $user->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Xóa người dùng thành công!',
            ]);
        } catch (\Exception $e) {
            Log::error('Delete User Error: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Lỗi hệ thống!'], 500);
        }
    }

    public function action($action, $id)
    {
        if (!in_array($action, ['delete', 'active', 'inactive'])) {
            return back()->with('error', 'Hành động không hợp lệ!');
        }

        if ($action === 'delete') {
            return $this->deleteUser($id);
        } elseif ($action === 'active') {
            return $this->toggleStatus($id, 1);
        } elseif ($action === 'inactive') {
            return $this->toggleStatus($id, 0);
        }
    }
    public function toggleStatus($id, $status = null)
    {
        try {
            $user = User::findOrFail($id);
            if (auth()->id() == $id) {
                return back()->with('error', 'Bạn không thể khóa tài khoản của chính mình!');
            }

            if ($status !== null) {
                $user->status = $status;
            } else {
                $user->status = !$user->status;
            }
            $user->save();

            return back()->with('success', 'Đã cập nhật trạng thái!');
        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra!');
        }
    }
    public function boot()
    {
        Paginator::useBootstrap();
    }
}