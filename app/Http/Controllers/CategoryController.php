<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    protected $unitPage = 0;

    public function __construct()
    {
        // $this->unitPage = Config::get('app.items_show_per_page');
        $unitPage = 10;
    }

    public function index()
    {
        $data_category = Category::paginate($this->unitPage);
        return view('category.index', compact('data_category'));
    }
    public function onSearch(Request $body)
    {
        $word = $body->word_search;

        if ($word) {
            $data_category = Category::where('id', 'like', '%' . $word . '%')
                ->orWhere('name', 'like', '%' . $word . '%')
                ->paginate($this->unitPage);
            // ->get();
        } else {
            $data_category = Category::paginate($this->unitPage);
        }

        return view('category.index', compact('data_category'));
    }

    public function getFormAdd()
    {
        return view('category/add');
    }

    public function onEdit($id = null)
    {
        if ($id) {
            $category = Category::find($id);
            return view('category/edit')->with('category', $category);
        } else {
            // add view
            return view('category/add');
        }
    }
    public function onUpdate(Request $body)
    {
        $rules = [
            'id' => 'required',
            'name' => 'required',
        ];

        $messages = [
            'required' => 'กรุณากรอกข้อมูล :attribute ให้ครบถ้วน',
            'numeric' => 'กรุณากรอกข้อมูล :attribute ให้เป็นตัวเลข',
        ];

        $id = $body->id;
        $temp = [
            'id' => $body->id,
            'name' => $body->name,
        ];
        //ตรงนี้เป็นการนําค่าจากฟอร์ม มาใส่ตัวแปร array temp เพราะ class Validator ต้องการ array
        $validator = Validator::make($temp, $rules, $messages);
        if ($validator->fails()) {
            return redirect('category/edit/' . $id)
                ->withErrors($validator)
                ->withInput();
        }
        // if not fails() continue;

        // save section
        $category = Category::find($id);
        $category->id = $body->id;
        $category->name = $body->name;

        $category->save();

        return redirect('category')
            ->with('ok', true)
            ->with('msg', 'บันทึกข้อมูลเรียบร้อยแล้ว');
    }

    public function onInsert(Request $body)
    {
        $rules = [
            'name' => 'required',
        ];

        $messages = [
            'required' => 'กรุณากรอกข้อมูล :attribute ให้ครบถ้วน',
        ];

        $temp = [
            'name' => $body->name,
        ];

        $validator = Validator::make($temp, $rules, $messages);
        if ($validator->fails()) {
            return redirect('category/add/')
                ->withErrors($validator)
                ->withInput();
        }

        $category = new Category();
        $category->name = $body->name;
        $category->save();

        return redirect('category')
            ->with('ok', true)
            ->with('msg', 'เพิ่มข้อมูลเรียบร้อยแล้ว ');
    }

    public function onRemove($id)
    {
        Category::find($id)->delete();
        return redirect('category')
            ->with('ok', true)
            ->with('msg', 'ลบข้อมูลสําเร็จ');
    }
}
