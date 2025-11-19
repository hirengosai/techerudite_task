@extends("layouts.app")

@section("title", "Login Page")

@section("content")

<style>
    /* General Reset and Body Styling */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

/* Form Container */
.form {
    background: white;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    width: 100%;
    max-width: 420px;
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Form Header */
.form h2 {
    color: #333;
    text-align: center;
    margin-bottom: 30px;
    font-size: 28px;
    font-weight: 600;
}

/* Form Group */
.form-group {
    margin-bottom: 20px;
}

/* Input Fields */
.form-group input[type="email"],
.form-group input[type="password"] {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    font-size: 15px;
    transition: all 0.3s ease;
    outline: none;
}

.form-group input[type="email"]:focus,
.form-group input[type="password"]:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-group input::placeholder {
    color: #999;
}

/* Error Messages */
.error {
    color: #e74c3c;
    font-size: 13px;
    margin-top: 6px;
    display: block;
}

/* Submit Button */
.form-group button[type="submit"] {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.form-group button[type="submit"]:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
}

.form-group button[type="submit"]:active {
    transform: translateY(0);
}

/* Registration Links */
.form-group p {
    text-align: center;
    color: #666;
    font-size: 14px;
    margin: 10px 0;
}

.form-group p a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.form-group p a:hover {
    color: #764ba2;
    text-decoration: underline;
}

/* Responsive Design */
@media (max-width: 480px) {
    .form {
        padding: 30px 20px;
    }

    .form h2 {
        font-size: 24px;
        margin-bottom: 25px;
    }

    .form-group input[type="email"],
    .form-group input[type="password"] {
        padding: 12px 15px;
        font-size: 14px;
    }

    .form-group button[type="submit"] {
        padding: 12px;
        font-size: 15px;
    }
}
</style>

<form class="form" action="{{ route('customer.login') }}" method="post">
    <h2>Customer Login</h2>
    @csrf
    <div class="form-group">
        <input type="email" name="email" id="email" placeholder="Email">
        @error("email")
         <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <input type="password" name="password" id="password" placeholder="Password">
        @error("password")
         <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <button type="submit">Login</button>
    </div>
    <div class="form-group">
        <p>Don't have an account? <a href="{{ route('admin.register') }}">Admin Register</a></p>
        <p>Don't have an account? <a href="{{ route('customer.register') }}">Customer Register</a></p>
    </div>
</form>

@endsection
