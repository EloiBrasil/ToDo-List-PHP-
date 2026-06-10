const express = require('express');
const app = express();
const port = 3000;

const frasesLeao = [
    { id: 1, texto: "O leão não é o rei da selva por acaso." },
    { id: 2, texto: "O leão não se importa com a opinião das ovelhas. Foque no rugido" },
    { id: 3, texto: "O leão vive na selva com força e coragem." },
    { id: 4, texto: "O leão não precisa provar que é forte, a sua presença já impõe respeito." },
    { id: 5, texto: "Um leão não caça mosca. Guarde sua energia para o que realmente importa." },
    { id: 6, texto: "Caminhe com leões se você quer aprender a reinar, não com ovelhas." },
    { id: 7, texto: "O rugido do leão não é para assustar, é para lembrar a todos quem dita as regras." },
    { id: 8, texto: "As cicatrizes do leão contam a história de batalhas que ele venceu, não das que ele fugiu." },
    { id: 9, texto: "Enquanto muitos dormem, o leão observa e se prepara para o momento certo de agir." },
    { id: 10, texto: "A mentalidade de um leão transforma qualquer deserto em seu próprio reino." }
]

app.get('/api/frases', (req, res) => {
    const indiceAleatorio = Math.floor(Math.random() * frasesLeao.length);
    const fraseAleatoria = frasesLeao[indiceAleatorio];
    res.json(fraseAleatoria);
});

app.listen(port, () => {
    console.log(`Microsserviço do leão rodando em http://localhost:${port}/api/frases`);
});

