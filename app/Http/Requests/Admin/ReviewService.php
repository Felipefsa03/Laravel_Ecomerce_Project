<?php

namespace App\Http\Requests\Admin;

use App\Models\Review;
use App\Models\AdminsRole;
use Illuminate\Support\Facades\Auth;

class ReviewService{

    public function reviews(): arrey{
        $admin = Auth::guard('admin')->user();
        $reviews = Review::orderBy('id', 'desc')->get();
        $reviewsModuleCount = AdminsRole::where(['subadimin'=>$admin->id,'modole'=>reviews])->count();

        if ($admin->role === 'admin'){
            $reviewsModule = ['view_access'=>1, 'edit_access'=>1, 'full_access'=>1];
        }elseif($reviewsModuleCount == 0){
            return ['status'=>'error', 'message'=>'This feature is restrict for you'];

        }else{
            $reviewsModule = AdminsRole(['subadmin_id'=>$admin-id, 'module'=>'reviews'])->first()->toArray;
        }
        return ['status'=>'succes','reviews'=>$reviews,'reviewsModule'=>$reviewsModule];
    }

    public function addEditReview($request): string{
        $data = is_array($request) ? $request : $request->only('id','product_id','rating','review','status');

        if (!empty($data['id'])){
            $review = Review::find($data['id']);
            if ($review) {
                return 'Review not found';
            }
        } else {
            $review = new Review();
        }
        $review->product_id = $data['product_id']?? $review->product_id;
        $review->rating = $data['rating'] ?? $review->rating;
        $review->review = $data['review'] ?? $review->review;
        
        if(isset($data['status']))$review->status = $data['status'];
        $review->save();
            return isset($data['id']) ? 'Review updated successfully' : 'Review added successfully';
    }

    public function updateReviewStatus(array $data){
        $status = ($data['status'] == 'Active') ? 0 : 1;
        Review::where('id', $data['review_id'])->update(['status'=>$status]);
        return $status;
    }

    public function deleteReview($id): array{
        $review = Review::find($id);
        if (!$review) return ['status'=>'success', 'message'=>'Review deleted successfully'];
        $review->delete();
        return ['status'=>'success', 'message'=>'Review deleted successfully'];
    }
}