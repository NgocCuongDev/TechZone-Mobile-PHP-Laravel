<x-layout-admin>
    <section class="">
        <div class="flex justify-between items-center bg-amber-300 rounded-xl mb-1 mt-1 p-3 gap-5">
            <h2 class="text-xl font-semibold mb-1 text-gray-800">
                {{ $title }}
            </h2>
            <div>
                <a href="{{route("orderdetail.create")}}" class="bg-green-700 px-5 py-2 text-white rounded-2xl">Thêm</a>
            </div>
        </div>
        <table class="border-collapse border border-gray-400 w-full">
            <thead>
                <tr>
                    <th class="border border-gray-300 p-2">ID</th>
                    <th class="border border-gray-300 p-2">Order ID</th>
                    <th class="border border-gray-300 p-2">Product ID</th>
                    <th class="border border-gray-300 p-2">Số lượng</th>
                    <th class="border border-gray-300 p-2">Gía</th>
                    <th class="border border-gray-300 p-2">Giảm giá</th>
                    <th class="border border-gray-300 p-2">Tổng</th>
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
                            {{$row->order_id}}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{$row->product_id}}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{$row->qty}}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{$row->price}}
                        </td>
                        <td class="border border-gray-300 p-2">
                            {{$row->discount}}
                        </td>   
                         <td class="border border-gray-300 p-2">
                            {{$row->amount}}
                        </td>                     
                        <td class="border border-gray-300 p-2 text-center">
                            <a href="#" class="bg-green-600 px-1 py-2 text-white rounded-2xl">Status</a>
                            <a href="{{route('orderdetail.edit',['orderdetail'=>$row->id])}}" class="bg-green-600 px-1 py-2 text-white rounded-2xl">Edit</a>
                            <a href="{{route('orderdetail.show',['orderdetail'=>$row->id])}}" class="bg-green-600 px-1 py-2 text-white rounded-2xl">Show</a>
                            <form action="{{route('orderdetail.destroy',['orderdetail'=>$row->id])}}" method="POST" class="inline-block">
                                @csrf
                                @method("DELETE")
                                <button type="submit" class="bg-green-600 px-1 py-2 text-white rounded-2xl">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach


            </tbody>
        </table>

    </section>
</x-layout-admin>
