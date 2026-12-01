<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Listing Limit Exceeded</title>
</head>
<body>
    <h2>Listing Limit Exceeded</h2>

    <p>A user has created more than the allowed number of listings.</p>

    <p>
        <strong>User:</strong> {{ $user->name ?? 'N/A' }}<br>
        <strong>Email:</strong> {{ $user->email ?? 'N/A' }}<br>
        <strong>Listings in last 15 minutes:</strong> {{ $listingCount }}
    </p>

    <p>
        The user has been logged out automatically.
    </p>
</body>
</html>