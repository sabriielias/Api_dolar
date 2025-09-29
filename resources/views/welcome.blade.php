<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conversión de Dólar a Pesos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { margin-top: 80px; }
    </style>
</head>
<body>
<div class="container">
    <div class="card shadow">
        <div class="card-body">
            <h2 class="mb-4">Convertí dólares a pesos argentinos 🇦🇷</h2>

            <form id="conversion-form">
                <div class="mb-3">
                    <label for="valor" class="form-label">Monto en dólares (USD)</label>
                    <input type="number" step="0.01" class="form-control" id="valor" required>
                </div>

                <div class="mb-3">
                    <label for="tipo" class="form-label">Tipo de cotización</label>
                    <select class="form-select" id="tipo">
                        <option value="blue">Blue</option>
                        <option value="oficial">Oficial</option>
                        <option value="mep">MEP</option>
                        <option value="tarjeta">Tarjeta</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Convertir</button>
            </form>

            <hr>

            <div id="resultado" class="mt-4" style="display:none;">
                <h4>Resultado:</h4>
                <p><strong>Tipo:</strong> <span id="tipoResultado"></span></p>
                <p><strong>Cotización:</strong> $<span id="cotizacion"></span></p>
                <p><strong>Resultado en pesos:</strong> $<span id="pesos"></span></p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('conversion-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const valor = document.getElementById('valor').value;
    const tipo = document.getElementById('tipo').value;

    fetch(`/api/convertir?valor=${valor}&tipo=${tipo}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert(data.error);
                return;
            }

            document.getElementById('tipoResultado').textContent = data.tipo;
            document.getElementById('cotizacion').textContent = data.cotizacion;
            document.getElementById('pesos').textContent = data.resultado_en_pesos;
            document.getElementById('resultado').style.display = 'block';
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Hubo un problema al convertir.');
        });
});
</script>
</body>
</html>
