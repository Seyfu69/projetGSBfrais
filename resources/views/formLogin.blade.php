@extends('layouts.master')

@section('content')
    <h1>
        Authentification
    </h1>
    <form method="POST" action="{{url('/authentifier')}}">
        {{csrf_field()}}
        <div class="col-md-10 card card-body bg-light">
            <div class="form-group">
                <label class="col-md-6">Identifiant</label>
                <div class="col-md-6">
                    <input type="text" name="login" value="" placeholder="votre identifiant" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-3">Mot de passe : </label>
                <div class="col-md-6">
                    <input type="password" name="pwd" value="" placeholder="votre mot de passe" class="form-control" required>
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-12 col-md-offset-3">
                    <button type="submit" class="btn btn-primary">
                        Valider
                    </button>
                    <button type="button" class="btn btn-secondary"
                            onclick="if (confirm('Annuler la saisie ?')) window.location='{{url('/')}}';">
                        Annuler
                    </button>
                </div>
            </div>
        </div>
    </form>
    @if(isset($erreur))
        <div class="alert alert-danger" role="alert">{{$erreur}}</div>
    @endif
@endsection
