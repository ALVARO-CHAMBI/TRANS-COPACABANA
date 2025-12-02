<template>
    <div class="container">
        <div class="row mt-2">
            <div class="form-search col-md-12">
                <div class="row  align-items-center">
                    <div class="col-md-3 text-center">
                        <p class="m-0 pt-2 pb-2 pr-1 pl-1 font-weight-bold" style="background:#ff8000;color:#fff">Búsqueda por medida</p>
                    </div>
                    <div class="col-md-2">
                        <!-- <label class="typo__label" for="list-ancho">Ancho</label> -->
                        <multiselect @input="addAncho" v-model="medida.ancho" name="ancho" :options="anchos" :multiple="false" :limit="1" :limit-text="limitText" :max-height="600" :show-no-results="false" :hide-selected="false" :show-labels="false" placeholder="Ancho (Ej:205)">
                            <span slot="noResult">Sin resultado</span>
                            <span slot="noOptions">Sin resultado</span>
                        </multiselect>
                    </div>
                    <div class="col-md-2">
                        <!-- <label for="list-alto">Alto</label> -->
                        <multiselect @input="addAlto" v-model="medida.alto" name="alto" :options="altos" :multiple="false" :limit="1" :limit-text="limitText" :max-height="600" :show-no-results="false" :hide-selected="false" :show-labels="false" placeholder="Alto (Ej:55)">
                            <span slot="noResult">Sin resultado</span>
                            <span slot="noOptions">Sin resultado</span>
                        </multiselect>
                    </div>
                    <div class="col-md-2">
                        <!-- <label for="list-diametro">Diámetro</label> -->
                        <multiselect @input="addDiametro" v-model="medida.diametro" name="diametro" :options="diametros" :multiple="false" :limit="1" :limit-text="limitText" :max-height="600" :show-no-results="false" :hide-selected="false" :show-labels="false" placeholder="Aro (Ej:16)">
                            <span slot="noResult">Sin resultado</span>
                            <span slot="noOptions">Sin resultado</span>
                        </multiselect>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-success text-white btn-block rounded-0 mouse-icon pt-2 pb-2" style="background:#0f1984" v-on:click="todoData()"><i class="fa fa-search" aria-hidden="true"></i>Buscar</button>
                        <!-- <a class="btn btn-success text-white btn-block rounded-0 mouse-icon pt-2 pb-2" style="background:#0f1984" :href="`/productos?ancho=${this.medida.ancho? this.medida.ancho.ancho : ''}&alto=${this.medida.alto ? this.medida.alto.alto : ''}&aro=${this.medida.diametro ? this.medida.diametro.diametro : ''}`"><i class="fa fa-search" aria-hidden="true"></i>Buscar</a> -->
                        <!-- <input type="button" class="btn btn-success text-white btn-block rounded-0 mouse-icon pt-2 pb-2" value="Ver todas" v-on:click="todoData()"> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
// import { EventBus } from './event-bus.js'; // check the path

var a = 1;
export default {
    // props: ['anchodata','altodata','diametrodata'],
    mounted() {
        if (localStorage.getItem('medida')) {
            try {
                this.medida = JSON.parse(localStorage.getItem('medida'));
                // this.calitemsubtotal();
            } catch(e) {
                localStorage.removeItem('medida');
            }
        }
        this.getmedida();
    },
    data(){
        return {
            anchos:[],
            altos:[],
            diametros:[],
            medida:{ancho:'',alto:'',diametro:''},
        }
    },
    created(){
        // console.log(this.anchodata);
        // this.medida.ancho = this.anchodata;
        // console.log(this.carrito);
        // EventBus.$on('carrito-changed', newCounter => {
        //     this.carrito = newCounter;
        // });
        
        
    },
    methods: {
        getmedida() {
            axios.get('/getmedidas?ancho='+this.medida.ancho+'&alto='+this.medida.alto+'&diametro='+this.medida.diametro)
                .then(response => {
                    console.log(response.data.medidas);
                    this.anchos = response.data.medidas.anchos;
                    this.altos = response.data.medidas.altos;
                    this.diametros = response.data.medidas.diametros;
                    
                }).catch((e)=>{
                    console.log(e);
                });
        },
        limitText (count) {
            return `y ${count} más`
        },
        addAncho(val){
            console.log(val);
            this.medida.alto = '';
            this.medida.diametro = '';
            this.getmedida();
        },
        addAlto(val){
            console.log(val);
            this.medida.diametro = '';
            this.getmedida();
        },
        addDiametro(val){
            console.log(val);
            this.getmedida();
            // this.medida.ancho = '';
            // this.medida.alto = '';
        },
        todoData(){
            console.log("buscar");
            console.log(JSON.stringify(this.medida));
            let medida = {ancho:this.medida.ancho,alto:this.medida.alto,diametro:this.medida.diametro};
            localStorage.setItem('medida',JSON.stringify(medida));
            // window.location.href = `/productos?ancho=${this.medida.ancho}&alto=${this.medida.alto}&aro=${this.medida.diametro}`;
            window.open(window.location.href = `/productos`);

            
        }
    }

}
</script>
<style src="vue-multiselect/dist/vue-multiselect.min.css"></style>
<style>
    .custom__tag {
    display: inline-block;
    padding: 3px 12px;
    background: #d2d7ff;
    margin-right: 8px;
    margin-bottom: 8px;
    border-radius: 10px;
    cursor: pointer;
}
</style>