<x-layout>


    <main class="pt-8 pb-16 lg:pt-16 lg:pb-24 bg-white dark:bg-gray-900 antialiased max-w-[60%] mx-auto my-15">
        <div class="flex justify-between px-4 mx-auto max-w-screen-xl ">
            <article
                class="mx-auto w-full max-w-2xl format format-sm sm:format-base lg:format-lg format-blue dark:format-invert">
                <a href="/product" class="hover:text-blue-700 hover:underline transition-all duration-200">&laquo; Back to
                    Product</a>
                <header class="my-4 lg:mb-6 not-format">
                    <address class="flex items-center mb-6 not-italic">
                        <div class="inline-flex items-center mr-3 text-sm text-gray-900 dark:text-white">
                            <img class="mr-4 w-16 h-16 rounded-full"
                                src="https://picsum.photos/id/{{ 237 + $product['id'] }}/200/300" alt="Jese Leos">
                            <div>
                                <a href="#" rel="author"
                                    class="text-xl font-bold text-gray-900 dark:text-white">{{ $product->user->name }}</a>
                                <p class="text-base text-gray-500 dark:text-gray-400">{{ $product->category->name }}</p>
                                <p class="text-base text-gray-500 dark:text-gray-400">
                                    {{ $product->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </address>
                    <h1
                        class="mb-4 text-3xl font-extrabold leading-tight text-gray-900 lg:mb-6 lg:text-4xl dark:text-white">
                        {{ $product['nama_produk'] }}</h1>
                </header>
                <p class="lead">{{ $product['deskripsi'] }}</p>

                <div class="my-5">
                    <h1 class="font-bold">
                        Harga :
                        <span>Rp {{ number_format($product['harga'], 0, ',', '.') }}</span>
                    </h1>
                </div>

                <div>
                    <button
                        class="py-1.5 px-6 rounded-full text-sm bg-amber-400 hover:cursor-pointer hover:bg-amber-500 transition-all duration-300">Beli</button>
                </div>
            </article>
        </div>
    </main>

</x-layout>
