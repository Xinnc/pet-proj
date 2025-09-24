<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Http\Requests\CreateItemRequest;
use App\Models\Genre;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function getItems(){
        $items = Item::with('genre')->accepted()->get();
        if($items->isEmpty()){
            return [
                'data' => []
            ];
        }
        $list = [];
        foreach($items as $item){
            $list[] = [
                'id' => $item->id,
                'title' => $item->title,
                'author' => $item->author,
                'year' => $item->year,
                'description' => $item->description,
                'genre' => $item->genre->name ?? null
            ];
        }
        return [
            'data' => $list,
        ];
    }

    public function getItem($id){
        throw_if(!Item::where('id', $id)->exists(), new ApiException(404, 'Item not found'));
        return [
            'data' => Item::where('id', $id)->first(),
        ];
    }

    public function addItem(CreateItemRequest $request){
        $validatedData = $request->validated();
        Item::create([
            'title' => $validatedData['title'],
            'author' => $validatedData['author'],
            'year' => $validatedData['year'],
            'description' => $validatedData['description'],
            'genre_id' => $validatedData['genre_id']
        ]);
        return [
            'message' => 'Item on moderation'
        ];
    }

    public function deleteItem($id){
        Item::where('id', $id)->delete();
        return [
            'message' => 'Item deleted'
        ];
    }

    public function getPendingItems(){
        return [
            'data' => Item::with('genre')->pending()->get()
        ];
    }

    public function approveItem($id){
        $item = Item::findOrFail($id);
        $item->update(['status' => 'accepted']);
        return [
            'message' => 'Item accepted'
        ];
    }

    public function rejectItem($id){
        Item::findOrFail($id)->update(['status' => 'rejected']);
        return [
            'message' => 'Item rejected'
        ];
    }

    public function search(Request $request){
        $query = $request->get('query');
        $items = Item::where('title', 'LIKE', '%'.$query.'%')->orWhere('author', 'LIKE', '%'.$query.'%')->orWhere('year', 'LIKE', '%'.$query.'%')->accepted()->get();

        return [
            'data' => $items
        ];
    }
}
