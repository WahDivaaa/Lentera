@extends('layout.sidebar')

@section('title')
    <h3 class="ml-4 mb-3 text-2xl font-bold">Tambah Category</h3>
@endsection

@section('admin')
    <div class="container mx-auto p-3">
        <div class="flex items-center justify-between mb-6">
            <h1 class="font-bold text-3xl"></h1>
            <a href="{{ route('adminpage.category.index') }}">
                <button type="button" class="btn bg-red-600 text-white py-1 px-4 rounded-lg hover:bg-red-700">
                    &lt; Back
                </button>
            </a>
        </div>

        <div class="mr-4 rounded-xl bg-gray-50">
            <div class=" shadow-lg rounded-xl overflow-hidden">
                <div class="p-6">
                    <h2 class="text-xl font-medium text-center text-gray-900 mb-6">Create a Category Here!</h2>
                    <form action="{{ route('adminpage.category.store') }}" method="POST"
                        data-redirect-route="/admin/category" id="" class="space-y-4 ">
                        @csrf

                        <div class="space-y-1">
                            <label for="">Category</label>
                            <input type="text" name="category"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring focus:ring-green-200">
                        </div>


                        <hr class="border-gray-300 my-4">
                        <button type="submit" id="create"
                            class="w-full btn bg-indigo-500/90 rounded-lg hover:bg-indigo-700 text-white p-3">
                            Tambah Category
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
