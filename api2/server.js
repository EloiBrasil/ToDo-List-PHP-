const express = require('express');
const app = express();
const port = 3001

app.get('/frases', async (req, res) => {
    try{
        const response = await fetch('https://zenquotes.io/api/random');
        const data = await response.json();
        const frase = data[0].q + " - " + data[0].a;
        res.json({ frase });
    } catch (error) {
        res.status(500).json({ erro: 'Erro ao buscar frase motivacional' });
    }
});

app.listen(port, () => {
    console.log(`Microsserviço de frases motivacionais rodando em http://localhost:${port}/frases`);
});
