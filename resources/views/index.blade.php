<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Candidate Management System</span>
        </div>
    </nav>

    <div class="container mt-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <h2>Add Candidate</h2>
        <form method="POST" action="/candidates/store">
            @csrf
        <label>First Name:</label><br>
        <input type="text" name="first_name" required><br><br>
        <label>Middle Name:</label><br>
        <input type="text" name="middle_name"><br><br>
        <label>Last Name:</label><br>
        <input type="text" name="last_name" required><br><br>
        <label>Gender:</label><br>
        <input type="radio" name="gender" value="Male">Male
        <input type="radio" name="gender" value="Female">Female<br><br>
        <label>Address:</label><br>
        <input type="text" name="address" required><br><br>
        <label>Position:</label><br>
        <select name="position" required>
            <option value="">Select Position</option>
            <option value="President">President</option>
            <option value="Vice President">Vice President</option>
            <option value="Secretary">Secretary</option>
            <option value="Treasurer">Treasurer</option>
            <option value="Auditor">Auditor</option>
</select>
    <br><br>
    <label>Party List:</label><br>
    <input type="text" name="party" required><br><br>
    <button type="submit" name="confirm">Confirm</button>
</form>
<hr>
<h1>Candidates List</h1>
<form method="GET" action="/candidates/search" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" placeholder="Look for candidate" class="form-control" value="{{ request('search', '') }}">
        <button class="btn btn-primary" type="submit">Search</button>
        <a href="/candidates" class="btn btn-secondary">Clear</a>
    </div>
</form>
<table border='1' cellpadding='20'>
    <tr>
        <th>First Name</th>
        <th>Middle Name</th>
        <th>Last Name</th>
        <th>Gender</th>
        <th>Address</th>
        <th>Position</th>
        <th>Party List</th>
        <th>Action</th>
    </tr>
@foreach($candidates as $candidate)
<tr>
    <td>{{ $candidate->first_name }}</td>
    <td>{{ $candidate->middle_name }}</td>
    <td>{{ $candidate->last_name }}</td>
    <td>{{ $candidate->gender }}</td>
    <td>{{ $candidate->address }}</td>
    <td>{{ $candidate->position }}</td>
    <td>{{ $candidate->party }}</td>
    <td>
        <a href="/candidates/{{ $candidate->id }}/edit">Edit</a>
        <form method="POST" action="/candidates/{{ $candidate->id }}/delete" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Are you sure you want to delete this candidate?')" style="background:none; border:none; color:blue; cursor:pointer; text-decoration:underline;">Delete</button>
        </form>
    </td>
</tr>
@endforeach
</table>
</body>
</html>