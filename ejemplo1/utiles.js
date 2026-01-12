var app = new Vue({
  el: '#app',
  data: {
    mensaje: 'Hola amiguitos',
    muestra:true,
    frutas:[{nombre:'manzana', cantidad:50},
            {nombre:'fresa',cantidad:30},
            {nombre:'pera',cantidad:10}],
    //frutas:['manzana','fresa','pera'],
    nuevaFruta:'',
    nuevoKilo:0,
    totalKilos:0,
    fotos:['fresa.jpg','manzana.jpg','limon.jpg','pera.jpg'],
    foto:''
  },

  mounted(){
    this.actualizaKilos();
  },
  methods:{
    cambiaFoto(){
        let indice = Math.floor(Math.random() * 4);
        this.foto = 'images/'+this.fotos[indice];

    },
    actualizaKilos(){
        total = 0;
        for(let i=0;i<this.frutas.length;i++){
            total += Number(this.frutas[i].cantidad);
        }
        this.totalKilos = total;
    },
    cambia(){
        this.muestra = !this.muestra;
    },
    anadeFruta(){
        this.frutas.push({nombre:this.nuevaFruta,cantidad:this.nuevoKilo});
        this.nuevaFruta = '';
        this.actualizaKilos();
    },
    borraFruta(){

    }
  }
})