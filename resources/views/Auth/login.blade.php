{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Employee Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            padding: 2rem;
        }
        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        .logo h2 {
            color: #667eea;
            font-weight: 600;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            width: 100%;
            padding: 10px;
        }
        .btn-primary:hover {
            opacity: 0.9;
        }
        .login-hint {
            font-size: 0.9rem;
            color: #6c757d;
            text-align: center;
            margin-top: 10px;
        }
        .role-badge {
            display: inline-block;
            padding: 0.25em 0.6em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.25rem;
            margin-left: 5px;
        }
        .badge-employee {
            background-color: #28a745;
            color: white;
        }
        .badge-manager {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">
            <h2>🔐 EMS Login</h2>
            <p class="text-muted">Enter your credentials to continue</p>
        </div>
        
        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <!-- Role Field - Simple Dropdown -->
            <div class="mb-3">
                <label for="role" class="form-label">Select Role</label>
                <select class="form-control @error('role') is-invalid @enderror" 
                        id="role" 
                        name="role" 
                        required>
                    <option value="">-- Select Your Role --</option>
                    <option value="employee" {{ old('role') == 'employee' ? 'selected' : '' }}>
                        Employee 
                        <span class="badge bg-success">Staff</span>
                    </option>
                    <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>
                        Manager 
                        <span class="badge bg-danger">Admin</span>
                    </option>
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="login" class="form-label">Email or Employee ID</label>
                <input type="text" 
                       class="form-control @error('login') is-invalid @enderror" 
                       id="login" 
                       name="login" 
                       value="{{ old('login') }}" 
                       required 
                       autofocus
                       placeholder="Enter email or employee ID">
                @error('login')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">
                    <span id="hintText">Enter your Employee ID (e.g., EMP001) or Email</span>
                </small>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           required
                           placeholder="Enter your password">
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        👁️
                    </button>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            
            <button type="submit" class="btn btn-primary" id="submitBtn">
                <span id="buttonText">Login</span>
            </button>
            
            <div class="login-hint">
                <p>Select your role to login to appropriate dashboard</p>
                <p class="small mt-2">
                    <strong>Demo Credentials:</strong><br>
                    Manager: MGR001 / password<br>
                    Employee: EMP001 / password
                </p>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const loginInput = document.getElementById('login');
            const hintText = document.getElementById('hintText');
            const submitBtn = document.getElementById('submitBtn');
            const buttonText = document.getElementById('buttonText');
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            
            // Update hint and button text based on role selection
            roleSelect.addEventListener('change', function() {
                const role = this.value;
                
                if (role === 'manager') {
                    hintText.textContent = 'Enter your Manager ID (e.g., MGR001) or Email';
                    buttonText.textContent = 'Login as Manager';
                    submitBtn.classList.remove('btn-primary');
                    submitBtn.classList.add('btn-danger');
                } else if (role === 'employee') {
                    hintText.textContent = 'Enter your Employee ID (e.g., EMP001) or Email';
                    buttonText.textContent = 'Login as Employee';
                    submitBtn.classList.remove('btn-danger');
                    submitBtn.classList.add('btn-primary');
                } else {
                    hintText.textContent = 'Enter your Employee ID (e.g., EMP001) or Email';
                    buttonText.textContent = 'Login';
                    submitBtn.classList.remove('btn-danger');
                    submitBtn.classList.add('btn-primary');
                }
                
                // Auto-fill based on role
                if (role === 'manager' && !loginInput.value) {
                    loginInput.placeholder = 'MGR001 or manager@example.com';
                } else if (role === 'employee' && !loginInput.value) {
                    loginInput.placeholder = 'EMP001 or employee@example.com';
                }
            });
            
            // Toggle password visibility
            togglePassword.addEventListener('click', function() {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    this.textContent = '🙈';
                } else {
                    passwordInput.type = 'password';
                    this.textContent = '👁️';
                }
            });
            
            // Auto-detect role from input
            loginInput.addEventListener('input', function() {
                const value = this.value.toUpperCase();
                
                if (value.startsWith('MGR') && roleSelect.value !== 'manager') {
                    roleSelect.value = 'manager';
                    roleSelect.dispatchEvent(new Event('change'));
                } else if (value.startsWith('EMP') && roleSelect.value !== 'employee') {
                    roleSelect.value = 'employee';
                    roleSelect.dispatchEvent(new Event('change'));
                }
            });
            
            // Initialize based on existing value
            if (roleSelect.value) {
                roleSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
</body>
</html>