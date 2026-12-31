@extends('layouts3.app')

@section('title', 'APP Android | Cerinter SC')

@section('content')
<style>
    .app-android-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: calc(100vh - 210px);
        padding: clamp(16px, 4vw, 48px) clamp(12px, 3vw, 32px);
    }

    .app-android-title {
        color: var(--sc-green-deep, #227a32);
        font-weight: 800;
        text-align: center;
        margin-bottom: 8px;
        font-size: clamp(1.6rem, 4vw, 2.6rem);
    }

    .app-android-subtitle {
        color: #555;
        text-align: center;
        margin-bottom: clamp(20px, 4vw, 40px);
        font-size: clamp(0.95rem, 2vw, 1.15rem);
    }

    .app-android-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));
        gap: clamp(16px, 3vw, 32px);
        width: 100%;
        max-width: 1100px;
    }

    .app-android-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: clamp(8px, 1.5vw, 16px);
        min-height: clamp(150px, 24vw, 260px);
        padding: clamp(18px, 3vw, 36px);
        border-radius: 18px;
        border: 4px solid transparent;
        color: #fff;
        text-align: center;
        text-decoration: none;
        box-shadow: 0 10px 26px rgba(35, 31, 32, 0.22);
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }

    .app-android-btn:hover,
    .app-android-btn:focus {
        color: #fff;
        text-decoration: none;
        transform: translateY(-4px);
        box-shadow: 0 16px 34px rgba(35, 31, 32, 0.3);
        filter: brightness(1.05);
    }

    .app-android-btn:active {
        transform: translateY(0);
    }

    .app-android-btn--debug {
        background: linear-gradient(135deg, #f7a600 0%, #d97706 100%);
        border-color: var(--sc-yellow, #FFF200);
    }

    .app-android-btn--release {
        background: linear-gradient(135deg, var(--sc-green-dark, #3DB44A) 0%, var(--sc-green-deep, #227a32) 100%);
        border-color: var(--sc-yellow, #FFF200);
    }

    .app-android-btn__icon {
        font-size: clamp(2.4rem, 6vw, 4rem);
        line-height: 1;
    }

    .app-android-btn__label {
        font-size: clamp(1.4rem, 3.6vw, 2.3rem);
        font-weight: 800;
        line-height: 1.15;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .app-android-btn__desc {
        font-size: clamp(0.85rem, 1.8vw, 1.1rem);
        opacity: 0.95;
        line-height: 1.35;
    }

    .app-android-btn__file {
        font-size: clamp(0.75rem, 1.4vw, 0.9rem);
        opacity: 0.85;
        word-break: break-word;
    }
</style>

<div class="app-android-wrap">
    <h1 class="app-android-title"><i class="fab fa-android mr-2"></i>APP Android</h1>
    <p class="app-android-subtitle">Escolha a versão do APK que deseja baixar.</p>

    <div class="app-android-grid">
        <a class="app-android-btn app-android-btn--debug"
           href="{{ asset('android/CerinterSC-1.0.0-debug.apk') }}"
           download="CerinterSC-1.0.0-debug.apk">
            <span class="app-android-btn__icon"><i class="fas fa-bug"></i></span>
            <span class="app-android-btn__label">Debug</span>
            <span class="app-android-btn__desc">Versão de desenvolvimento / testes</span>
            <span class="app-android-btn__file">CerinterSC-1.0.0-debug.apk</span>
        </a>

        <a class="app-android-btn app-android-btn--release"
           href="{{ asset('android/CerinterSC-1.0.0-release.apk') }}"
           download="CerinterSC-1.0.0-release.apk">
            <span class="app-android-btn__icon"><i class="fas fa-check-circle"></i></span>
            <span class="app-android-btn__label">Release</span>
            <span class="app-android-btn__desc">Versão estável para uso</span>
            <span class="app-android-btn__file">CerinterSC-1.0.0-release.apk</span>
        </a>
    </div>
</div>
@endsection
