new Vue({
    el: "#div",
    data: {
        nuevo: {
            id: null,
            codigo: "",
            descripcion: "",
            cantidad: 1,
            
            precio: 0
        },
        productos: [],
        editandoIndex: null
    },

    mounted() {
        this.cargarProductos();
    },

    methods: {
        cargarProductos() {
            fetch("listar_articulos.php")
                .then(res => res.json())
                .then(data => this.productos = data);
        },

        anadirProducto() {
            if (!this.nuevo.codigo || !this.nuevo.descripcion) return;

            let url = this.editandoIndex !== null
                ? "editar_articulo.php"
                : "guardar_articulo.php";

            fetch(url, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(this.nuevo)
            })
            .then(() => {
                this.cargarProductos();
                this.resetFormulario();
            });
        },

        editarProducto(index) {
            this.editandoIndex = index;
            this.nuevo = { ...this.productos[index] };
        },

        borrarProducto(index) {
            fetch("borrar_articulo.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ id: this.productos[index].id })
            })
            .then(() => this.cargarProductos());
        },

        resetFormulario() {
            this.nuevo = {
                id: null,
                codigo: "",
                descripcion: "",
                cantidad: 1,
                precio: 0
            };
            this.editandoIndex = null;
        }
    }
});
