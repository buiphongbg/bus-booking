<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Booking') }} <small>(Chi nhanh Phan Thiet)</small>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="grid md:grid-cols-2 sm:grid-cols-1 gap-10 py-6">
                    <label class="block px-6">
                        <span class="text-gray-700">Chon noi khoi hanh</span>
                        <select class="block w-full mt-1">
                            <option>Saigon</option>
                            <option>Phan Thiet</option>
                            <option>Nha Trang</option>
                        </select>
                    </label>
                    <label class="block px-6">
                        <span class="text-gray-700">Chon noi den</span>
                        <select class="block w-full mt-1">
                            <option>Saigon</option>
                            <option>Phan Thiet</option>
                            <option>Nha Trang</option>
                        </select>
                    </label>
                </div>
            </div>

            <div class=" mt-2 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 max-w-md">
                    <div class="grid grid-cols-2 gap-2">
                        <label class="block">
                            <span class="text-gray-700">Chon Ngay Di</span>
                            <input
                              type="date"
                              class="
                                mt-1
                                block
                                w-full
                                rounded-md
                                border-gray-300
                                shadow-sm
                                focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50
                              "
                            />
                        </label>
                    </div>
                </div>
            </div>

            <div class="container mx-auto">
                <div class="grid grid-cols-4 gap-6">
                  <div>1</div>
                  <div>2</div>
                  <div>3</div>
                  <div>4</div>
                </div>
            </div>
        </div>

        <div id="main" class="grid lg:grid-cols-3 gap-1 justify-evenly"> 
            <div class="bg-green-700 w-26 h-12">1</div> 
            <div class="bg-green-500 w-26 h-12">2</div> 
            <div class="bg-green-300 w-26 h-12">3</div> 
            <div class="bg-green-700 w-26 h-12">4</div> 
            <div class="bg-green-500 w-26 h-12">5</div> 
            <div class="bg-green-300 w-26 h-12">6</div> 
        </div> 
    </div>
</x-app-layout>
