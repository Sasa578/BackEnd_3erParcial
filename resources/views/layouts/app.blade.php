<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Harmony')</title>

    <style>
        /* --- Tu CSS (Corregido y plano) --- */
        ::selection {
            background: #ffffff16;
            color: snow;
        }
        ::placeholder {
            color: #fffafa4f;
            letter-spacing: 1px;
        }
        *,
        *::after,
        *::before {
            padding: 0;
            margin: 0;
            outline: none;
            border: none;
            background: transparent;
            color: #fffafa;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            user-select: none;
            font-weight: 100;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
            transition: all 0.12s ease-in-out;
        }

        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            width: 100vw;
            background-color: #121416;
        }
        body::after {
            content: "";
            display: block;
            position: fixed;
            top: 0;
            left: 0;
            z-index: -1;
            width: 100%;
            height: 100%;
            filter: blur(16px) opacity(0.64) brightness(1.32);
            margin: 0;
            background: url(https://4.bp.blogspot.com/-1hBZaDQV6lY/XD930XvmeRI/AAAAAAAAAuM/Mb0nonSZOFkk0umjU7mXMdMhroDjvTq0ACKgBGAs/w919-h516-p-k-no-nu/bitcoin-cryptocurrency-cube-abstract-4-4k.jpg) center / cover;
        }

        .form {
            display: flex;
            justify-content: center;
            align-items: stretch;
            flex-flow: column;
            background: #ffffff16;
            box-shadow: 0 8px 32px 0 #ffffff16;
            backdrop-filter: blur(8px);
            border-radius: 6px;
            border: 1px solid #ffffff04;
            padding: 0;
            width: 80%;
            max-width: 240px; /* Reducido para que quepan más campos en el registro */
        }
        .form * {
            transition: all 0.24s ease-in-out;
        }
        .form > .title {
            letter-spacing: 8px;
            font-size: 24px;
            padding: 32px;
            text-align: center;
            text-transform: uppercase;
        }
        .form > .actions {
            padding: 32px 0;
        }
        .form .buttons {
            display: flex;
            justify-content: space-evenly;
            align-items: center;
        }
        .form .buttons > * {
            margin: 0 !important;
        }

        input {
            line-height: 56px;
            padding: 0 24px;
            background: #00000012;
            letter-spacing: 1px;
        }
        input:hover {
            background: #00000016;
        }
        input:focus {
            background: #00000024;
        }

        button,
        .button-link { /* Clase para los <a> que parecen botones */
            display: block;
            cursor: pointer;
            background: #00000012;
            line-height: 44px;
            padding: 0 24px;
            border-radius: 4px;
            border: 1px solid #ffffff12;
            margin: 32px auto;
            letter-spacing: 1px;
            text-transform: uppercase;
            width: fit-content;
            text-decoration: none;
            text-align: center;
        }
        button:hover,
        .button-link:hover {
            border: 1px solid #ffffff16;
            background: #ededed0f;
        }
        button:active,
        .button-link:active {
            transform: scale(0.96);
        }
        button.flat,
        .button-link.flat {
            background: #ededed0f;
            border: 0;
            line-height: 46px;
            padding: 0 25px;
        }
        button.flat:hover,
        .button-link.flat:hover {
            border: 0;
            background: #ededed24;
        }

        .shine {
            position: relative;
            overflow: hidden;
        }
        .shine::after {
            content: "";
            background-color: #ededed0f;
            background: linear-gradient(
                100deg,
                #ffffff00 40%,
                #ededed0f 50%,
                #ffffff00 60%
            )
            #ededed0f;
            background-size: 200% 100%;
            background-position-x: 180%;
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            bottom: 0;
            z-index: -1;
            opacity: 0;
        }
        .shine:hover::after,
        .shine.active::after {
            animation: 1.2s Shine ease-in-out infinite;
            opacity: 1;
        }

        @keyframes Shine {
            to {
                background-position-x: -20%;
            }
        }
        
        /* --- Estilo para Errores de Laravel --- */
        .error-message {
            color: #ff9e9e;
            font-size: 13px;
            padding: 8px 24px 0px 24px;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

    @yield('content')

</body>
</html>