<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Http\Requests\ReviewRequest;
use App\Models\Item;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function getReviews(){
        $reviews = Review::with('user')->get();
        if($reviews->isEmpty()){
            return [
                'data' => []
            ];
        }
        $list = [];
        foreach($reviews as $review){
            $list[] = [
                'id' => $review->id,
                'content' => $review->content,
                'rating' => $review->rating,
                'user' => $review->user->username,
                'item_id' => $review->item_id
            ];
        }
        return [
            'data'=>$list,
        ];
    }

    public function addReview(ReviewRequest $request, $id){
        $validated = $request->validated();
        Review::create([
            'content' => $validated['content'],
            'user_id' => $request->user()['id'],
            'rating' => $validated['rating'],
            'item_id' => $id
        ]);

        return [
            'message'=>'Review added',
        ];
    }

    public function deleteReview(Request $request, $id){
        throw_if(Review::where('id', $id)->first()['user_id'] != $request->user()['id'], new ApiException(403, 'Forbidden for you'));
        Review::where('id', $id)->delete();
        return [
            'message'=>'Review deleted',
        ];
    }

    public function updateReview(ReviewRequest $request, $id){
        throw_if(Review::where('id', $id)->first()['user_id'] != $request->user()['id'], new ApiException(403, 'Forbidden for you'));
        $validated = $request->validated();
        Review::where('id', $id)->update([
            'content' => $validated['content'],
            'rating' => $validated['rating']
        ]);
        return [
            'message'=>'Review updated',
        ];
    }
}
