<x-layout>

    <section class="w-full h-[calc(100vh-67.6px)] overflow-hidden relative">
        <video id="hero-video" class="w-full h-full object-cover brightness-[30%] absolute" disablePictureInPicture
            autoplay muted playsinline>
            <source src="{{ asset('/video/hero1.mp4') }}" type="video/mp4">
        </video>

        <div class="relative z-10 flex items-center justify-center h-full">
            <div class="text-center space-y-10 max-w-[50%] text-white">
                <h1 class="text-7xl font-bold text-amber-50 font-calSans">Book safe your self</h1>
                <p class="text-lg font-light pb-4 font-montserat">LGPSIVI adalah platform penjualan e-book digital yang
                    bekerja sama
                    dengan
                    berbagai
                    penulis handal dan kreator inspiratif dari berbagai penjuru sosial media. Kami menghadirkan beragam
                    karya berkualitas yang dirancang untuk memberikan wawasan, hiburan, serta pengalaman membaca yang
                    menarik bagi para pembaca di era digital.</p>
                <a href="/product" class="py-3 px-10 bg-amber-500 rounded-4xl font-montserat">Click for detail</a>
            </div>
        </div>

    </section>

</x-layout>
