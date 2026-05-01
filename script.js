async function buscarPokemon() {
    const nome = document.getElementById("pokemon").value.toLowerCase();
    const resultado = document.getElementById("resultado");

    if(nome == ""){
        resultado.innerHTML = "Digite o nome de um Pokémon.";
        return;
    }
    try{
        const resposta = await fetch(`api.php?pokemon=${nome}`);
        const dados = await resposta.json();

        if (dados.success) {
            resultado.innerHTML = `
                <div class="pokemon-card">

                    <div class="pokemon-imagem">
                        <img src="${dados.imagem}" alt="Imagem do Pokémon">
                    </div>

                    <div class="pokemon-info">
                        <h2>${dados.nome}</h2>
                        <p><strong>Altura:</strong> ${dados.altura}</p>
                        <p><strong>Peso:</strong> ${dados.peso}</p>
                        <p><strong>Tipo:</strong> ${dados.tipo}</p>
                    </div>

                </div>
            `;
        } else{
            resultado.innerHTML= ` <p class="erro">${dados.message}</p>`;
        }
        
    } catch(erro){
        resultado.innerHTML = "<p class = 'erro'>Ocorreu um erro ao buscar o Pokémon. Tente novamente.</p>";
    }
    
}