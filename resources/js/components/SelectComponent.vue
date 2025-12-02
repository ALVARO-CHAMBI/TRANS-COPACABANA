<!-- Vue component -->
<template>
    <div>

        <div class="row">
            <label for="pais" class="col-sm-2 col-form-label">Pais</label>
            <div class="col-sm-7">
                <multiselect @input="selectPais" v-model="pais_id" :options="pais" :multiple="false" :limit="1" :limit-text="limitText" :max-height="600" :show-no-results="false" :hide-selected="false" :show-labels="false" track-by="id" label="nombre" placeholder="">
                    <!-- <template slot="singleLabel" slot-scope="{ option }"><strong>{{ option.nombre }}</strong> is written in<strong>  {{ option.id }}</strong></template> -->
                    <span slot="noResult">Sin resultado</span>
                    <span slot="noOptions">Sin resultado</span>
                </multiselect>
            </div>
        </div>

        <div class="row mt-3">
            <label for="ciudad" class="col-sm-2 col-form-label">Ciudad</label>
            <div class="col-sm-7">
                <multiselect v-model="ciudad_id" :options="ciudads" :multiple="false" :limit="1" :limit-text="limitText" :max-height="600" :show-no-results="false" :hide-selected="false" :show-labels="false" track-by="id" label="nombre" placeholder="">
                    <span slot="noResult">Sin resultado</span>
                    <span slot="noOptions">Sin resultado</span>
                </multiselect>
                <input id="ciudad" type="hidden" name="ciudad_id" v-model="ciudad_id.id" required>
            </div>
        </div>

</div>
</template>

<script>
  export default {
    props: ['paises','ciudad'],
    // OR register locally
    data () {
      return {
        pais_id: '',
        ciudad_id: '',
        ciudads:[],
        pais:[],
      }
    },
    created() {
        console.log(this.ciudad);
        if(this.paises){
            this.pais = JSON.parse(this.paises);
            console.log(this.pais);
            if(this.ciudad){
                this.pais.forEach(p=>{
                    if(p.ciudads){
                        let inx = p.ciudads.findIndex(ciudad=>ciudad.id==this.ciudad);
                        console.log(inx);
                        if(inx > -1){

                            this.pais_id = p;
                            this.ciudads = p.ciudads;
                            this.ciudad_id = p.ciudads[inx];
                        }

                    }

                });
            }
        }


        // axios.get(`http://127.0.0.1:8000/usuario`)
        // .then(response => {

        // this.posts = response.data
        // console.log('probando')
        // })
        // .catch(e => {
        // this.errors.push(e)
        // })
    },
    methods:{
        limitText (count) {
            return `y ${count} más`
        },
        selectPais(data){
            console.log(this.pais_id);
            console.log(data);
            if(data.ciudads.length>0){
                this.ciudads = data.ciudads;
            }

        }
    }
}
</script>

<!-- New step!
     Add Multiselect CSS. Can be added as a static asset or inside a component. -->
<style src="vue-multiselect/dist/vue-multiselect.min.css"></style>

