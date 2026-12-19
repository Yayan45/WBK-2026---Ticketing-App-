<x-layouts.app>
    <div class="min-h-screen bg-blue-900 hero">
        <div class="text-center text-white hero-content">
            <div class="max-w-4xl">
                <h1 class="text-5xl font-bold">Hi, Amankan Tiketmu yuk.</h1>
                <p class="py-6">
                    BengTix: Beli tiket, auto asik.
                </p>
            </div>
        </div>
    </div>

    <section class="px-6 py-12 mx-auto max-w-7xl">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl italic font-black uppercase">Event</h2>
            <div class="flex gap-2">
                <a href="{{ route('home') }}">
                    <x-user.category-pill :label="'Semua'" :active="!request('kategori')" />
                </a>
                @foreach($categories as $kategori)
                <a href="{{ route('home', ['kategori' => $kategori->id]) }}">
                    <x-user.category-pill :label="$kategori->nama" :active="request('kategori') == $kategori->id" />
                </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach($events as $event)
            <x-user.event-card :title="$event->judul" :date="$event->tanggal_waktu" :location="$event->lokasi"
                :price="$event->tikets_min_harga" :image="$event->gambar" />
            @endforeach
        </div>
    </section>
</x-layouts.app>