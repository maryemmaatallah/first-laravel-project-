@extends('layouts.app')

@section('title', 'Mon Profil')

@section('content')
<div style="max-width:700px; margin:0 auto;">
    <h1>Mon Profil</h1>

    {{-- Informations du profil --}}
    <div style="background:white; padding:30px; border-radius:10px; border:1px solid #ddd; margin-bottom:20px;">
        <h2 style="color:#333; margin-bottom:20px; font-size:18px;">Informations du profil</h2>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div style="margin-bottom:20px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Nom</label>
                <input type="text" name="name"
                       value="{{ old('name', $user->name) }}"
                       style="width:100%; padding:10px; border:1px solid {{ $errors->userErrors()->has('name') ? '#dc3545' : '#ddd' }}; border-radius:5px; font-size:16px;">
                @error('name')
                <p style="color:#dc3545; margin-top:5px; font-size:14px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Email</label>
                <input type="email" name="email"
                       value="{{ old('email', $user->email) }}"
                       style="width:100%; padding:10px; border:1px solid {{ $errors->userErrors()->has('email') ? '#dc3545' : '#ddd' }}; border-radius:5px; font-size:16px;">
                @error('email')
                <p style="color:#dc3545; margin-top:5px; font-size:14px;">{{ $message }}</p>
                @enderror
            </div>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div style="background:#fff3cd; padding:15px; border-radius:5px; margin-bottom:20px;">
                <p style="color:#856404;">Votre email n'est pas vérifié.
                    <a href="{{ route('verification.send') }}" style="color:#FF2D20;">
                        Renvoyer l'email de vérification
                    </a>
                </p>
            </div>
            @endif

            <div style="display:flex; align-items:center; gap:15px;">
                <button type="submit"
                        style="background:#FF2D20; color:white; padding:10px 25px; border:none; border-radius:5px; cursor:pointer; font-size:16px;">
                    💾 Sauvegarder
                </button>
                @if (session('status') === 'profile-updated')
                <span style="color:#28a745; font-size:14px;">✅ Profil mis à jour !</span>
                @endif
            </div>
        </form>
    </div>

    {{-- Changer le mot de passe --}}
    <div style="background:white; padding:30px; border-radius:10px; border:1px solid #ddd; margin-bottom:20px;">
        <h2 style="color:#333; margin-bottom:20px; font-size:18px;">Changer le mot de passe</h2>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <div style="margin-bottom:20px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Mot de passe actuel</label>
                <input type="password" name="current_password"
                       style="width:100%; padding:10px; border:1px solid {{ $errors->updatePassword->has('current_password') ? '#dc3545' : '#ddd' }}; border-radius:5px; font-size:16px;">
                @error('current_password', 'updatePassword')
                <p style="color:#dc3545; margin-top:5px; font-size:14px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Nouveau mot de passe</label>
                <input type="password" name="password"
                       style="width:100%; padding:10px; border:1px solid {{ $errors->updatePassword->has('password') ? '#dc3545' : '#ddd' }}; border-radius:5px; font-size:16px;">
                @error('password', 'updatePassword')
                <p style="color:#dc3545; margin-top:5px; font-size:14px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:20px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation"
                       style="width:100%; padding:10px; border:1px solid #ddd; border-radius:5px; font-size:16px;">
            </div>

            <div style="display:flex; align-items:center; gap:15px;">
                <button type="submit"
                        style="background:#FF2D20; color:white; padding:10px 25px; border:none; border-radius:5px; cursor:pointer; font-size:16px;">
                    🔒 Mettre à jour
                </button>
                @if (session('status') === 'password-updated')
                <span style="color:#28a745; font-size:14px;">✅ Mot de passe mis à jour !</span>
                @endif
            </div>
        </form>
    </div>

    {{-- Supprimer le compte --}}
    <div style="background:white; padding:30px; border-radius:10px; border:1px solid #dc3545; margin-bottom:20px;">
        <h2 style="color:#dc3545; margin-bottom:10px; font-size:18px;">Supprimer le compte</h2>
        <p style="color:#666; margin-bottom:20px;">Une fois supprimé, toutes vos données seront effacées définitivement.</p>

        <form method="POST" action="{{ route('profile.destroy') }}"
              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.')">
            @csrf
            @method('DELETE')

            <div style="margin-bottom:20px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">
                    Confirmez avec votre mot de passe
                </label>
                <input type="password" name="password"
                       style="width:100%; padding:10px; border:1px solid #dc3545; border-radius:5px; font-size:16px;">
                @error('password', 'userDeletion')
                <p style="color:#dc3545; margin-top:5px; font-size:14px;">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    style="background:#dc3545; color:white; padding:10px 25px; border:none; border-radius:5px; cursor:pointer; font-size:16px;">
                🗑️ Supprimer mon compte
            </button>
        </form>
    </div>

</div>
@endsection
