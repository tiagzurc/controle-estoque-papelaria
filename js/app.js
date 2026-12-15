// Envia os dados do formulário para o PHP usando JavaScript (fetch).
document.addEventListener("DOMContentLoaded", function () {
  const formulario = document.querySelector(".formulario");

  if (!formulario) {
    return;
  }

  formulario.addEventListener("submit", function (evento) {
    evento.preventDefault();

    const dados = new FormData(formulario);
    dados.append("tipo", formulario.dataset.tipo);

    fetch("php/receber.php", {
      method: "POST",
      body: dados
    })
      .then(function (resposta) {
        return resposta.json();
      })
      .then(function (resultado) {
        const mensagem = document.querySelector(".mensagem");
        mensagem.textContent = resultado.mensagem;
        mensagem.className = resultado.sucesso
          ? "mensagem sucesso"
          : "mensagem erro";

        if (resultado.sucesso) {
          formulario.reset();
        }
      })
      .catch(function () {
        const mensagem = document.querySelector(".mensagem");
        mensagem.textContent = "Não foi possível enviar os dados.";
        mensagem.className = "mensagem erro";
      });
  });
});
