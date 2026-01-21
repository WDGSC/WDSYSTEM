<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Login</title>

    <!-- BOOTSTAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom styles for this template-->
    <link href="{{ asset('public_assets/css/sb-admin-2.min.css') }}" rel="stylesheet">

</head>

<body class="vh-100 vw-100 d-flex justify-content-center items-center bg-gradient-primary">
    <form
        class="flex h-max w-72 flex-col items-center justify-center gap-[15px] rounded-md bg-neutral-100 px-[20px] py-7"
        action="">
        <p class="text-2xl font-bold text-black">LogIn</p>
        <div class="relative w-full">
            <label class="text-sm font-medium text-[#4e4e4e]" for="form10-email">Email</label>
            <input
                class="w-full rounded border border-solid border-[#e5e5e5] bg-transparent p-2 outline-none focus:border focus:border-solid focus:border-[#4e4e4e] focus:shadow-none"
                type="email" id="form10-email" required />
        </div>
        <div class="relative w-full">
            <label class="text-sm font-medium text-[#4e4e4e]" for="form10-password">Password</label>
            <input
                class="w-full rounded border border-solid border-[#e5e5e5] bg-transparent p-2 outline-none focus:border focus:border-solid focus:border-[#4e4e4e] focus:shadow-none"
                type="password" id="form10-password" required />
        </div>
        <button
            class="h-11 w-full cursor-pointer rounded border-0 bg-[#5a28cc] text-center text-lg font-medium text-white outline-none"
            type="submit">LogIn</button>
        <div class="group mt-0">
            <a class="text-base font-normal text-[#5a28cc] no-underline group-hover:underline" href="/#"> Forgot
                Password? </a>
        </div>
    </form>

</body>

</html>