@extends('layouts.app')

@section('title', 'SMTP Configuration - Admin')

@section('content')
    <div class="az-content az-content-dashboard">
        <div class="container">
            <div class="az-content-body">
                <div class="az-dashboard-one-title">
                    <div>
                        <div class="az-content-breadcrumb">
                            <span>Email Settings</span>
                            <span>SMTP Configuration</span>
                        </div>
                        <h2 class="az-dashboard-title">SMTP Configuration</h2>
                    </div>
                </div>

                @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>
                @endif

                <div class="mg-b-20">
                    <div class="row row-sm">
                        <div class="col-sm-12 col-md-12 col-lg-12">
                            <div class="card">
                                <h2 class="card-header border-bottom mb-4">
                                    SMTP Settings
                                </h2>
                                <div class="card-body">
                                    <form action="{{ route('smtp.update') }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="form-group">
                                            <label for="mail_mailer">Mail Mailer</label>
                                            <input type="text" class="form-control" id="mail_mailer" name="MAIL_MAILER" value="{{ old('MAIL_MAILER', $smtpSettings->MAIL_MAILER ?? 'smtp') }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="mail_host">Mail Host</label>
                                            <input type="text" class="form-control" id="mail_host" name="MAIL_HOST" value="{{ old('MAIL_HOST', $smtpSettings->MAIL_HOST ?? '') }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="mail_port">Mail Port</label>
                                            <input type="number" class="form-control" id="mail_port" name="MAIL_PORT" value="{{ old('MAIL_PORT', $smtpSettings->MAIL_PORT ?? '') }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="mail_username">Mail Username</label>
                                            <input type="text" class="form-control" id="mail_username" name="MAIL_USERNAME" value="{{ old('MAIL_USERNAME', $smtpSettings->MAIL_USERNAME ?? '') }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="mail_password">Mail Password</label>
                                            <input type="password" class="form-control" id="mail_password" name="MAIL_PASSWORD" value="{{ old('MAIL_PASSWORD', $smtpSettings->MAIL_PASSWORD ?? '') }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="mail_encryption">Mail Encryption</label>
                                            <select class="form-control" id="mail_encryption" name="MAIL_ENCRYPTION">
                                                <option value="ssl" {{ (old('MAIL_ENCRYPTION', $smtpSettings->MAIL_ENCRYPTION ?? '') == 'ssl') ? 'selected' : '' }}>SSL</option>
                                                <option value="tls" {{ (old('MAIL_ENCRYPTION', $smtpSettings->MAIL_ENCRYPTION ?? '') == 'tls') ? 'selected' : '' }}>TLS</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="mail_from_address">Mail From Address</label>
                                            <input type="email" class="form-control" id="mail_from_address" name="MAIL_FROM_ADDRESS" value="{{ old('MAIL_FROM_ADDRESS', $smtpSettings->MAIL_FROM_ADDRESS ?? '') }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="mail_from_name">Mail From Name</label>
                                            <input type="text" class="form-control" id="mail_from_name" name="MAIL_FROM_NAME" value="{{ old('MAIL_FROM_NAME', $smtpSettings->MAIL_FROM_NAME ?? config('app.name')) }}" required>
                                        </div>

                                        <div class="mt-4">
                                            <button type="submit" class="btn btn-primary">Update SMTP Settings</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
