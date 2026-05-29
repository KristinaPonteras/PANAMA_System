<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="card shadow border-0 rounded-4 mx-auto" style="max-width: 700px;">

            <div class="card-body p-5">

                <div class="text-center">

                    <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" width="120" class="mb-3">

                    <h2 class="fw-bold text-success">
                        {{ Auth::user()->name }}
                    </h2>

                    <p class="text-muted">
                        {{ Auth::user()->email }}
                    </p>

                </div>

                <hr class="my-4">

                <h4 class="text-success mb-4">
                    Account Information
                </h4>

                <p>
                    <strong>User ID:</strong>
                    {{ Auth::user()->id }}
                </p>

                <p>
                    <strong>Joined:</strong>
                    {{ Auth::user()->created_at->format('F d, Y') }}
                </p>

                <hr class="my-4">

                <div class="d-flex gap-3">

                    <a href="/" class="btn btn-success">
                        Back Home
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button class="btn btn-outline-danger">
                            Logout
                        </button>
                    </form>

                </div>

                <hr class="my-4">

                <div class="mt-4">

                    <h4 class="text-danger mb-3">
                        Danger Zone
                    </h4>

                    <p class="text-muted">
                        Permanently delete your account.
                    </p>

                    <form method="POST" action="{{ route('profile.destroy') }}">

                        @csrf
                        @method('DELETE')

                        <div class="mb-3">

                            <input type="password" name="password" class="form-control" placeholder="Enter password"
                                required>

                        </div>

                        <button class="btn btn-danger" onclick="return confirm('Delete account permanently?')">

                            Delete Account

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</body>

</html>