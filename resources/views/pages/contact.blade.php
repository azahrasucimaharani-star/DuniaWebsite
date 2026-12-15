<x-site-layout title="Kontak | SELI" description="Hubungi PT Semanggi Lentera Indonesia untuk konsultasi website, aplikasi custom, dan sistem bisnis.">
    <section class="contact-hero" aria-labelledby="contact-hero-title">
        <div class="contact-hero__matrix" aria-hidden="true"></div>
        <div class="contact-hero__glow" aria-hidden="true"></div>
        <div class="contact-hero__content reveal">
            <p class="contact-hero__badge"><span aria-hidden="true"></span>Konsultasi gratis · Respons kurang dari 24 jam</p>
            <h1 id="contact-hero-title">Ceritakan Kebutuhan Anda. Kami bantu <em>mewujudkannya.</em></h1>
            <div class="contact-hero__actions">
                <a class="contact-action contact-action--primary" href="{{ route('whatsapp') }}">Chat WhatsApp</a>
                <a class="contact-action contact-action--glass" href="#contact-form">Kirim Pesan</a>
            </div>
        </div>
        <div class="contact-horizon" aria-hidden="true">
            <span class="contact-horizon__mark"><i></i><i></i><i></i></span>
        </div>
    </section>

    <section class="contact-main" aria-labelledby="contact-main-title">
        <div class="section-shell">
            <header class="contact-main__heading reveal">
                <span class="section-index">Mulai Percakapan</span>
                <h2 id="contact-main-title">Siap berdiskusi? Pilih cara paling nyaman untuk Anda.</h2>
                <p>Bagikan kebutuhan Anda melalui formulir atau hubungi tim kami langsung. Kami akan membantu memetakan langkah awal yang realistis.</p>
            </header>

            <div class="contact-layout">
                <div class="contact-info">
                    <x-glass-card class="contact-info__card reveal">
                        <span class="section-index">01 / Informasi</span>
                        <h3>Datang atau hubungi kami</h3>
                        <address>
                            <div><small>Alamat</small><p>{{ config('content.company.address') }}</p></div>
                            <div><small>Email</small><a href="mailto:{{ config('content.company.email') }}">{{ config('content.company.email') }}</a></div>
                            <div><small>WhatsApp</small><a href="{{ route('whatsapp') }}">{{ config('content.company.phone_display') }}</a></div>
                            <div><small>Jam kerja</small><p>Senin–Jumat · 09.00–17.00 WIB</p></div>
                        </address>
                        <x-pill-button :href="route('whatsapp')" variant="glass">Chat via WhatsApp</x-pill-button>
                    </x-glass-card>

                    <div class="map-panel reveal">
                        <iframe title="Lokasi kantor SELI di Yogyakarta" src="https://www.openstreetmap.org/export/embed.html?bbox=110.350%2C-7.825%2C110.380%2C-7.795&amp;layer=mapnik" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

                <x-glass-panel class="contact-form-panel reveal" id="contact-form">
                    <div class="contact-form-panel__heading">
                        <span class="section-index">02 / Formulir</span>
                        <h3>Kirim detail singkat</h3>
                    </div>

                    @if (session('status'))
                        <div class="form-success" role="status" tabindex="-1" data-form-feedback>{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="form-errors" role="alert" tabindex="-1" aria-labelledby="form-error-title" data-form-feedback>
                            <strong id="form-error-title">Periksa kembali data berikut:</strong>
                            <ul>
                                @foreach ($errors->keys() as $field)
                                    <li><a href="#{{ $field }}">{{ $errors->first($field) }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.submit') }}" novalidate>
                        @csrf
                        <div class="field">
                            <label for="name">Nama</label>
                            <input id="name" name="name" type="text" autocomplete="name" required aria-required="true" aria-describedby="name-hint @error('name') name-error @enderror" @error('name') aria-invalid="true" @enderror value="{{ old('name') }}">
                            <p id="name-hint">Nama lengkap atau nama perusahaan.</p>
                            @error('name')<p class="field__error" id="name-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="form-row">
                            <div class="field">
                                <label for="email">Email</label>
                                <input id="email" name="email" type="email" autocomplete="email" required aria-required="true" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror value="{{ old('email') }}">
                                @error('email')<p class="field__error" id="email-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="field">
                                <label for="phone">Telepon</label>
                                <input id="phone" name="phone" type="tel" autocomplete="tel" required aria-required="true" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror value="{{ old('phone') }}">
                                @error('phone')<p class="field__error" id="phone-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="field">
                            <label for="service">Jenis layanan</label>
                            <select id="service" name="service" required aria-required="true" @error('service') aria-invalid="true" aria-describedby="service-error" @enderror>
                                <option value="">Pilih layanan</option>
                                @foreach (config('content.services') as $service)
                                    <option @selected(old('service') === $service['title'])>{{ $service['title'] }}</option>
                                @endforeach
                            </select>
                            @error('service')<p class="field__error" id="service-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field">
                            <label for="message">Pesan</label>
                            <textarea id="message" name="message" rows="6" required aria-required="true" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                            @error('message')<p class="field__error" id="message-error">{{ $message }}</p>@enderror
                        </div>
                        <button class="pill-button pill-button--primary" type="submit">
                            <span>Kirim Pesan</span>
                            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
                        </button>
                    </form>
                </x-glass-panel>
            </div>
        </div>
    </section>
</x-site-layout>
