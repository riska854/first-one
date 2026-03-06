<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Http\Requests\CreatePostRequest;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //Retriving All the data from database
        $posts = Post::later();


        //This Method is return the index.blade.php view
        return view('posts.index',compact('posts'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //This Method is return thr create.blade.php view
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreatePostRequest $request)
    {
        $data = new Post;
        $input = $request->all();
        // dd($input);
        if($file = $request->file('file'))
        {
            $name = $file->getClientOriginalName();
            $file->move('images', $name);//parameter 1 location of file that move to, parameter 2 name of the file
            $input['path'] = $name;
            $data->path = $name;
        }
        $data->user_id = 4;
        $data->is_admin = 0;
        $data->title = $request->title;
        $data->content = $request->content;
        $data->save();
        $input['user_id'] = 4;
        $input['is_admin'] = 0;
        
        // dd($input);
        // Post::create($request);

        // $file = $request->file('file');
        // echo "<br>";

        // echo $file->getClientOriginalName();
        // echo "<br>";

        // echo $file->getSize();
        // echo "<br>";
        
        // $this->validate($request, [
        //     'title'=>'required|max:4',
        // ]);

        // return $request->all();
        // return $request->get('title');
        // return $request->title;

        //Creating the information or Storing the information in database
        // Post::create($request->all());

        //This Method call the Index() function in Controller
        // return redirect('/posts');

        // $input = $request->all();
        // $input['title'] = $request->title;
        // Post::create($request->all());

        // $post = new Post;
        // $post->tile = $request->title;
        // $post->save();
        return redirect('posts');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //Find the post with specific ID
        $post = Post::findOrFail($id);

        //Return the view show.blade.php
        return view('posts.show',compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //Find the post with specific ID
        $post = Post::findOrFail($id);
        
        //Return the view edit.blade.php
        return view('posts.edit',compact('post'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $post->update($request->all());
        // $posts = Post::all();
        // return view('posts.index',compact('posts'));
        return redirect('/posts');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = Post::findOrfail($id)->delete();
        $posts = Post::all();
        return view('posts.index',compact('posts'));
        // return redirect('/posts');
    }

    public function contact()
    {
        $people = ['rutik','jenil','pujan','dharmik','jash','vishnu'];
        return view('contact',compact('people'));
    }

    public function show_post($id, $name, $password)
    {
        // return view('post')->with('id',$id);
        return view('post',compact('id','name','password'));
    }
}
