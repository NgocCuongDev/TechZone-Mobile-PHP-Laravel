<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                {{ $title }}
            </h2>
            <div>
                <a href="{{ route('banner.create') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">
                    <i class="fa-solid fa-plus"></i> Thêm
                </a>
                <a href="{{ route('banner.trash') }}" class="bg-red-600 px-5 py-2 ml-1 text-white rounded-2xl">
                    <i class="fa-solid fa-trash"></i> Thùng rác
                </a>
            </div>
        </div>
        <table class=" border-collapse border border-gray-400 img-center text-center w-full">
            <thead>
                <tr>
                    <th class="border border-gray-300 p-2">ID</th>
                    <th class="border border-gray-300 p-2">Hình</th>
                    <th class="border border-gray-300 p-2">Tên banner</th>
                    <th class="border border-gray-300 p-2">Liên kết</th>
                    <th class="border border-gray-300 p-2">Vị trí</th>
                    <th class="border border-gray-300 p-2">Chức năng</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($list as $row)
                    <tr>
                        <td class="border border-gray-300 p-2">
                            {{$row->id}}
                        </td>
                        <td class="border border-gray-300 p-2">
                            <img src="{{ asset('images/banners/' . $row->image) }}" class='w-40 h40'
                                alt="{{ $row->image }}">
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{$row->name}}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{$row->link}}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{$row->position}}
                        </td>                        
                        <td class="border border-gray-300 p-2 text-center">
                            <a href="#" class=" px-2 text-3xl">
                                @if ($row->status == 1)
                                    <i class="fa-solid fa-toggle-on text-green-800"></i>
                                @else
                                    <i class="fa-solid fa-toggle-off text-red-800"></i>
                                @endif
                            </a>
                            <a href="{{ route('banner.edit', ['banner' => $row->id]) }}">
                                <i class="fa-regular fa-pen-to-square text-yellow-600 px-1 text-3xl"></i>
                            </a>
                            <a href="{{ route('banner.show', ['banner' => $row->id]) }}">
                                <i class="fa-solid fa-eye text-blue-800 px-1 text-2xl"></i>
                            </a>
                            <a href="{{ route('banner.delete', ['banner' => $row->id]) }}">
                                <i class="fa-solid fa-trash text-black-800 px-1 text-2xl"></i>
                            </a>
                            {{-- <form action="{{route('banner.destroy',['banner'=>$row->id])}}" method="POST" class="inline-block">
                                @csrf
                                @method("DELETE")
                                <button type="submit" class="bg-green-600 px-1 py-2 text-white rounded-2xl">Delete</button>
                            </form> --}}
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
