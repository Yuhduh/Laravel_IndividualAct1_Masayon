<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Candidate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Candidate Management System</span>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2 class="mb-4">Edit Candidate</h2>
                
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card shadow">
                    <div class="card-body">
                        <form method="POST" action="/candidates/{{ $candidate->id }}/update">
                            @csrf
                            <div class="mb-3">
                                <label for="first_name" class="form-label">First Name:</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" value="{{ $candidate->first_name }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="middle_name" class="form-label">Middle Name:</label>
                                <input type="text" class="form-control" id="middle_name" name="middle_name" value="{{ $candidate->middle_name }}">
                            </div>

                            <div class="mb-3">
                                <label for="last_name" class="form-label">Last Name:</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" value="{{ $candidate->last_name }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gender:</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="gender_male" name="gender" value="Male" {{ $candidate->gender === 'Male' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="gender_male">Male</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="gender_female" name="gender" value="Female" {{ $candidate->gender === 'Female' ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="gender_female">Female</label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">Address:</label>
                                <input type="text" class="form-control" id="address" name="address" value="{{ $candidate->address }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="position" class="form-label">Position:</label>
                                <select class="form-select" id="position" name="position" required>
                                    <option value="">Select Position</option>
                                    <option value="President" {{ $candidate->position === 'President' ? 'selected' : '' }}>President</option>
                                    <option value="Vice President" {{ $candidate->position === 'Vice President' ? 'selected' : '' }}>Vice President</option>
                                    <option value="Secretary" {{ $candidate->position === 'Secretary' ? 'selected' : '' }}>Secretary</option>
                                    <option value="Treasurer" {{ $candidate->position === 'Treasurer' ? 'selected' : '' }}>Treasurer</option>
                                    <option value="Auditor" {{ $candidate->position === 'Auditor' ? 'selected' : '' }}>Auditor</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="party" class="form-label">Party List:</label>
                                <input type="text" class="form-control" id="party" name="party" value="{{ $candidate->party }}" required>
                            </div>

                            <div class="d-grid gap-2 d-sm-flex justify-content-sm-end">
                                <button type="submit" class="btn btn-primary">Update Candidate</button>
                                <a href="/candidates" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
