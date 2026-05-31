<x-layout>

    <form class="max-w-md mx-auto my-8">
        @if (request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        @if (request('author'))
            <input type="hidden" name="author" value="{{ request('author') }}">
        @endif
        <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Search</label>
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                        d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>
            </div>
            <input type="search" id="search"
                class="block w-full p-3 ps-9 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"
                placeholder="Search" autofocus name="search" />
            <button type="submit"
                class="absolute end-1.5 bottom-1.5 text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Search</button>
        </div>
    </form>

    <section class="dark:bg-gray-900 max-w-[80%] mx-auto">
        <div class="py-3 px-4 mx-auto max-w-screen-xl lg:px-6">
            <div class="grid gap-8 lg:grid-cols-3">
                @forelse ($products as $product)
                    <article
                        class="p-6 bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700">
                        <div class="flex justify-between items-center mb-5 text-gray-500">
                            <a href="/product?category={{ $product->Category->name }}"
                                class="{{ $product->Category->color }} text-primary-600 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800 hover:text-gray-800 hover:cursor-pointer transition-all duration-200">
                                {{ $product->Category->name }}
                            </a>
                            <span class="text-sm">{{ $product->created_at->diffForHumans() }}</span>
                        </div>
                        <h2
                            class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white hover:underline">
                            <a href="#">{{ Str::limit($product['nama_produk'], 50) }}</a>
                        </h2>
                        <p class="mb-4 font-light text-gray-500 dark:text-gray-400">
                            {{ Str::limit($product['deskripsi'], 100) }}</p>

                        <a href="/product?author={{ $product->User->id }}">
                            <div class="flex justify-between items-center">
                                <div
                                    class="flex items-center space-x-4 hover:cursor-pointer hover:text-blue-700 hover:underline transition-all duration-200">
                                    <img class="w-7 h-7 rounded-full"
                                        src="https://picsum.photos/id/{{ 237 + $product['id'] }}/200/300"
                                        alt="Random" />
                                    <span class="font-medium dark:text-white text-sm">
                                        {{ Str::limit($product->User->name, 20) }}
                                    </span>
                                </div>
                        </a>
                        <a href="/product/{{ $product['slug'] }}"
                            class="inline-flex items-center font-medium text-sm text-primary-600 dark:text-primary-500 hover:underline hover:text-blue-700">
                            Selengkapnya
                            <svg class="ml-2 w-4 h-4" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </a>
                    </article>
                @empty
                    <div class="col-span-full flex flex-col items-center py-10 space-y-3">
                        <h1 class="text-3xl font-bold text-slate-600">
                            DATA TIDAK DITEMUKAN!
                        </h1>

                        <div class=" text-center space-y-5">
                            <p class="text-xl">
                                Refresh Halaman
                            </p>
                            <a href="/product" class="hover:cursor-pointer"><ion-icon name="reload-outline"
                                    class="text-xl"></ion-icon></a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <div class="max-w-[60%] mx-auto my-8">
        {{ $products->links() }}
    </div>
</x-layout>
