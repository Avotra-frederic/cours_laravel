<section class="h-dvh bg-[url('/assets/img/1.jpg')] bg-cover">
        <div class="container mx-auto h-full">
            <div class="grid grid-cols-2 h-full">
                <div class="h-full flex flex-col justify-center gap-5">
                    <h1 class="text-4xl">{{ $title }}</h1>
                    <p class="mb-5">
                        {{ $description}}
                    </p>
                    @isset($btn)
                        <div>
                            <a href="" class="bg-slate-500 px-7 py-5 rounded-full shadow-xl text-white shadow-blue-400">Get
                            Started</a>
                        </div>
                    @endisset
                </div>
                <div>

                </div>
            </div>
        </div>
    </section>