<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                {{ $title }}
            </h2>
            <div>
                <a href="{{ route('post.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>
        <table class="border-collapse border border-gray-400 text-center w-full">
            <thead>
                <tr>
                    <th class="border border-gray-300 p-2">ID</th>
                    <th class="border border-gray-300 p-2">Topic ID</th>
                    <th class="border border-gray-300 p-2">Slug</th>
                    <th class="border border-gray-300 p-2">Nội Dung</th>
                    <th class="border border-gray-300 p-2">Mô tả</th>
                    <th class="border border-gray-300 p-2">Hình thu nhỏ</th>
                    <th class="border border-gray-300 p-2">Kiểu</th>
                    <th class="border border-gray-300 p-2">Chức năng</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($list as $row)
                    <tr>
                        <td class="border border-gray-300 p-2">
                            {{ $row->id }}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{ $row->topic_id }}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{ $row->slug }}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{ $row->content }}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{ $row->description }}
                        </td>
                        <td class="border border-gray-300 p-2">
                            <img src="{{ asset('images/posts/' . $row->thumbnail) }}" class='w-40 h-40'
                                alt="{{ $row->thumbnail }}">
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{ $row->type }}
                        </td>
                        <td class="border border-gray-300 p-2 text-center">
                            <a href="{{ route('post.restore', ['post' => $row->id]) }}">
                                <i class="fa-solid fa-trash-can-arrow-up text-yellow-500 px-1 text-3xl"></i>
                            </a>
                            <a href="{{ route('post.show', ['post' => $row->id]) }}">
                                <i class="fa-solid fa-eye text-blue-800 px-1 text-2xl"></i>
                            </a>
                            <form action="{{ route('post.destroy', ['post' => $row->id]) }}" method="POST"
                                class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="  text-red-800 px-1 text-2xl">
                                    <i class="fa-solid fa-trash "></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div>
            {{{ $list->links() }}}
        </div>
    </section>
</x-layout-admin>
