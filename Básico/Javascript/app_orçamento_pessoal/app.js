//Criando a classe despesa
class Despesa {
  constructor(ano, mes, dia, desc, valor, tipo) {
    this.ano = ano;
    this.mes = mes;
    this.dia = dia;
    this.desc = desc;
    this.valor = valor;
    this.tipo = tipo;
  }

  validarDado() {
    for (let i in this) {
      if (this[i] === undefined || this[i] === "" || this[i] === null) {
        return false;
      }
    }
    return true;
  }
}

class Bd {
  constructor() {
    let id = localStorage.getItem("id");
    if (id === null) {
      localStorage.setItem("id", 0);
    }
  }
  getProximoId() {
    let proximoId = localStorage.getItem("id");
    return parseInt(proximoId) + 1;
  }

  gravar(d) {
    //   JSON.stringify() e JSON.parse()
    let id = this.getProximoId();

    localStorage.setItem(id, JSON.stringify(d));
    localStorage.setItem("id", id);
  }

  recuperarRegistros() {
    //Inserindo em um array
    let despesas = Array();

    //Recuperando os dados
    let id = localStorage.getItem("id");

    for (let i = 0; i <= id; i++) {
      let despesa = JSON.parse(localStorage.getItem(i));
      if (despesa !== null) {
        despesa.id = i;
        despesas.push(despesa);
      }
    }
    return despesas;
  }

  pesquisar(despesa) {
    let despesasFiltradas = Array();
    despesasFiltradas = this.recuperarRegistros();

    // Filtro de ano

    if (despesa.ano != "") {
      despesasFiltradas = despesasFiltradas.filter((d) => d.ano == despesa.ano);
    }
    //Filtro de mes
    if (despesa.mes != "") {
      despesasFiltradas = despesasFiltradas.filter((d) => d.mes == despesa.mes);
    }
    //Filtro de dia
    if (despesa.dia != "") {
      despesasFiltradas = despesasFiltradas.filter((d) => d.dia == despesa.dia);
    }
    //Filtro de descrição
    if (despesa.desc != "") {
      despesasFiltradas = despesasFiltradas.filter(
        (d) => d.desc == despesa.desc
      );
    }
    //Filtro de valor
    if (despesa.valor != "") {
      despesasFiltradas = despesasFiltradas.filter(
        (d) => d.valor == despesa.valor
      );
    }
    //Filtro de tipo
    if (despesa.tipo != "") {
      despesasFiltradas = despesasFiltradas.filter(
        (d) => d.tipo == despesa.tipo
      );
    }
    return despesasFiltradas;
  }

  remover(id) {
    localStorage.removeItem(id);
  }
}

let bd = new Bd();

//ciando a função cadastar ddespesa
function cadastrarDespesa() {
  //Recuperando variáveis
  let ano = document.getElementById("ano");
  let mes = document.getElementById("mes");
  let dia = document.getElementById("dia");
  let desc = document.getElementById("descricao");
  let valor = document.getElementById("valor");
  let tipo = document.getElementById("tipo");

  //instanciando a classe despesa
  let despesa = new Despesa(
    ano.value,
    mes.value,
    dia.value,
    desc.value,
    valor.value,
    tipo.value
  );

  if (despesa.validarDado()) {
    // dialog de sudcesso
    bd.gravar(despesa);
    document.getElementById("errorModalLabel").innerHTML = "Sucesso!";
    document.getElementById("errorModalBody").innerHTML =
      "Informações adicionadas com sucesso!";
    document.getElementById("errorModalButton").innerHTML = "Fechar";
    $("#sucessoModal").modal("show");

    // Limpando capoms
    ano.value = "";
    mes.value = "";
    dia.value = "";
    desc.valuw = "";
    valor.value = "";
    tipo.value = "";
  } else {
    // dialog de erro
    document.getElementById("errorModalLabel").innerHTML = "Falha ao gravar";
    document.getElementById("errorModalBody").innerHTML =
      "Ainda há campos a ser preenchidos";
    document.getElementById("errorModalButton").innerHTML = "Voltar e Corrigir";
    $("#sucessoModal").modal("show"); //jquery
  }
}

// Persistencia dentro do storage

function carregaListaDespesas(despesas = Array(), filtro = false) {
  // let despesas = Array(); essa linha pode ser retirada
  if (despesas.length === 0 && filtro == false) {
    despesas = bd.recuperarRegistros();
  }

  let listaDespesas = document.getElementById("listaDespesas");
  listaDespesas.innerHTML = "";

  despesas.forEach(function (d) {
    let row = listaDespesas.insertRow();
    row.insertCell(0).innerHTML = `${d.dia}/${d.mes}/${d.ano}`;

    switch (d.tipo) {
      case "1":
        d.tipo = "Alimentação";
        break;
      case "2":
        d.tipo = "Educação";
        break;
      case "3":
        d.tipo = "Lazer";
        break;
      case "4":
        d.tipo = "Saúde";
        break;
      case "5":
        d.tipo = "Transporte";
        break;
    }
    row.insertCell(1).innerHTML = `${d.tipo}`;
    row.insertCell(2).innerHTML = `${d.desc}`;
    row.insertCell(3).innerHTML = `${d.valor}`;

    //Criar botão de explusão
    let btn = document.createElement("buttom");
    btn.className = "btn btn-danger";
    btn.innerHTML = "<i class = 'fas fa-times'></i>";
    btn.id = `id_despesa_${d.id}`; // associando o id ao botão todos os botões terão ids
    btn.onclick = function () {
      //remover despesa
      let id = this.id.replace("id_despesa_", "");
      bd.remover(id);
      //inserir um modas

      window.location.reload();
    };
    row.insertCell(4).append(btn);
    console.log(d);
  });
}

//Pesquisando despesas
function pesquisarDespesa() {
  let ano = document.getElementById("ano").value;
  let mes = document.getElementById("mes").value;
  let dia = document.getElementById("dia").value;
  let desc = document.getElementById("descricao").value;
  let valor = document.getElementById("valor").value;
  let tipo = document.getElementById("tipo").value;

  let despesa = new Despesa(ano, mes, dia, desc, valor, tipo);

  let despesas = bd.pesquisar(despesa);

  carregaListaDespesas(despesas, true);
}

//Removendo despesas
