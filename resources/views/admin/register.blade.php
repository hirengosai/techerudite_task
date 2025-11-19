@extends("layouts.app")

@section("title", "Register Page")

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
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
    border-radius: 12px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.25);
    width: 100%;
    max-width: 450px;
    animation: slideUp 0.6s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Form Header */
.form h2 {
    color: #2c3e50;
    text-align: center;
    margin-bottom: 35px;
    font-size: 30px;
    font-weight: 700;
    position: relative;
    padding-bottom: 15px;
}

.form h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    border-radius: 2px;
}

/* Form Group */
.form-group {
    margin-bottom: 22px;
    position: relative;
}

/* Input Fields */
.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="password"] {
    width: 100%;
    padding: 15px 20px;
    border: 2px solid #e8e8e8;
    border-radius: 8px;
    font-size: 15px;
    transition: all 0.3s ease;
    outline: none;
    background-color: #fafafa;
}

.form-group input[type="text"]:focus,
.form-group input[type="email"]:focus,
.form-group input[type="password"]:focus {
    border-color: #f5576c;
    background-color: white;
    box-shadow: 0 0 0 4px rgba(245, 87, 108, 0.1);
}

.form-group input::placeholder {
    color: #aaa;
    font-weight: 400;
}

/* Error Messages */
.error {
    color: #e74c3c;
    font-size: 13px;
    margin-top: 8px;
    display: block;
    font-weight: 500;
    animation: shake 0.3s ease;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

/* Submit Button */
.form-group button[type="submit"] {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 17px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 10px;
}

.form-group button[type="submit"]:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(245, 87, 108, 0.4);
}

.form-group button[type="submit"]:active {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(245, 87, 108, 0.3);
}

/* Login Link */
.form-group p {
    text-align: center;
    color: #666;
    font-size: 14px;
    margin-top: 20px;
}

.form-group p a {
    color: #f5576c;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s ease;
}

.form-group p a:hover {
    color: #f093fb;
    text-decoration: underline;
}

/* Input Field Icons Effect */
.form-group input[type="text"]:valid,
.form-group input[type="email"]:valid,
.form-group input[type="password"]:valid {
    border-color: #d0d0d0;
}

/* Responsive Design */
@media (max-width: 480px) {
    body {
        padding: 15px;
    }

    .form {
        padding: 30px 25px;
    }

    .form h2 {
        font-size: 26px;
        margin-bottom: 30px;
    }

    .form-group input[type="text"],
    .form-group input[type="email"],
    .form-group input[type="password"] {
        padding: 13px 16px;
        font-size: 14px;
    }

    .form-group button[type="submit"] {
        padding: 14px;
        font-size: 15px;
    }
}

/* Optional: Add a subtle pattern to the form background */
.form::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background:
        linear-gradient(45deg, transparent 48%, rgba(245, 87, 108, 0.02) 49%, rgba(245, 87, 108, 0.02) 51%, transparent 52%),
        linear-gradient(-45deg, transparent 48%, rgba(240, 147, 251, 0.02) 49%, rgba(240, 147, 251, 0.02) 51%, transparent 52%);
    background-size: 20px 20px;
    pointer-events: none;
    border-radius: 12px;
}
</style>
<form class="form" action="{{ route('admin.register') }}" method="post">
    <h2>Admin Register</h2>
    @csrf

    <div class="form-group">
        <input type="text" name="fname" id="fname" placeholder="First Name" value="{{ old('fname') }}">
        @error("fname")
        <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <input type="text" name="lname" id="lname" placeholder="Last Name" value="{{ old('lname') }}">
        @error("lname")
        <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <input type="email" name="email" id="email" placeholder="Email" value="{{ old('email') }}">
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
        <button type="submit">Register</button>
    </div>

    <div class="form-group">
        <p>Already have an account?
        <p>Already have an account? <a href="{{ route('customer.login') }}">Customer Login</a></p>
        <p>Already have an account? <a href="{{ route('admin.login') }}">Admin Login</a></p>
        </p>
    </div>
</form>

@endsection
