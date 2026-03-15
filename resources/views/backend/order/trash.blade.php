<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                {{ $title }}
            </h2>
            <div>
                <a href="{{ route('order.index') }}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Về danh
                    sách</a>
            </div>
        </div>
        <table class="border-collapse border border-gray-400 w-full">
            <thead>
                <tr>
                    <th class="border border-gray-300 p-2">ID</th>
                    <th class="border border-gray-300 p-2">Tên Order</th>
                    <th class="border border-gray-300 p-2">Email</th>
                    <th class="border border-gray-300 p-2">Số điện thoại</th>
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
                            {{$row->name}}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{$row->email}}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{$row->phone}}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{$row->address}}
                        </td>   
                        <td class="border border-gray-300 p-2 text-center">
                            <a href="{{ route('order.restore', ['order' => $row->id]) }}">
                                <i class="fa-regular fa-pen-to-square text-yellow-500 px-1 text-3xl"></i>
                            </a>
                            <a href="{{ route('order.show', ['order' => $row->id]) }}">
                                <i class="fa-solid fa-eye text-blue-800 px-1 text-2xl"></i>
                            </a>
                            <form action="{{ route('order.destroy', ['order' => $row->id]) }}" method="POST"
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
