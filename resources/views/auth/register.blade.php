<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/auth.css')
</head>
<body>
    <!-- From Uiverse.io by VIJAYAACHI --> 
<div class="form-container">
  <p class="title">Login</p>
  <form class="form" method="post" action="/register">
    @csrf
    <div class="input-group">
      <label for="name">Name</label>
      <input placeholder="" id="username" name="name" type="text" />
    </div>
    <div class="input-group">
      <label for="phone">Phone</label>
      <input placeholder="" id="phone" name="phone" type="phone" />
      <label for="email">Email</label>
      <input placeholder="" id="email" name="email" type="email" />
      <label for="confirmationemail">confirmation email</label>
      <input placeholder="" type="emailconfirmation" />
            <label for="password">Password</label>
			<input type="password" name="password" id="password" placeholder="">
         </div>
    <button style="margin-top:6%;" class="sign">Submit</button>
  </form>
  @if ($errors->any())
  <div class="alert alert-danger">
    <ul>
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
  <div class="social-message">
    <div class="line"></div>
    <p class="message">Entre Details to view Virtual Tour</p>
    <div class="line"></div>
  </div>
</div>
    
</body>
</html>