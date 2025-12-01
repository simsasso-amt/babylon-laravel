<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Babylon in Laravel</title>

    {{-- CDN di Babylon, se li usavi già --}}
    <script src="https://cdn.babylonjs.com/babylon.js"></script>
    <script src="https://cdn.babylonjs.com/loaders/babylonjs.loaders.min.js"></script>
</head>
<body>
    <canvas id="renderCanvas" style="width: 100%; height: 100vh;"></canvas>

    {{-- Il tuo script principale --}}
    <script src="{{ asset('js/main.js') }}"></script>

    <script>
        // Se nel tuo main.js usi percorsi dei modelli, puoi centralizzarli qui
        window.BABYLON_MODELS = {
            room: "/models/scene.glb",
            sedia: "/models/sedia.glb",
        };
    </script>
</body>
</html>
