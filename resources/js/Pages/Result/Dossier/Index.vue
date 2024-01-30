<template>
  <div class="card">
    <div class="card-header">
      <div class="card-title"> Result Dossier</div>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-md-3">
          <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Registered Session-Term</span>
                </div>
                <select class="form-control custom-select" v-model="filters.registration" @change="loadResultTemplateContructor">
                    <option value="">-- Select --</option>
                    <option v-for="reg in my_reg_terms" :key="reg.id" 
                        :value="reg">{{reg.session_term.session.session_name + ' - ' + reg.session_term.term.term_name}}
                    </option>
                </select>
            </div>
        </div>
      </div>
      <div class="row mt-3" v-if="filters.registration">
        <div class="col-md-12" v-if="filters.registration.result_sample">
          <TemplateConstructor  :registration_data="filters.registration" :key="refresh_key"/>
        </div>
        <div class="col-md-12" v-else>
          <div class="alert alert-danger">
            <p>There is NO define Result Template for the Selected Registration Session. </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import TemplateConstructor from "./Templates/Index.vue";
import Main from "@/Layout/Wrappers/baseLayout";

export default {
  components: {
    VueElementLoading,
    Spinner,
    toastr,
    TemplateConstructor
  },
  props:{
    user_id: String
  },
  data(){
    return {
      my_reg_terms:[],
      refresh_key:0,
      filters:{
        registration: false
      },
    }
  },
  methods:{
    getUserRegistration(){
      axios
        .get(route('result.client.dossier.student_reg', {user_id: this.user_id}))
        .then((res) => {
          if(res.data.status){
            this.my_reg_terms = res.data.data;
          }
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
        });
    },
    loadResultTemplateContructor(){
      this.refresh_key += 1;
      // console.log('o yes', this.filters)
    },
  },
  mounted(){
    // console.log(this.user_id);
    this.getUserRegistration();
  },
  layout: (h, page) => h(Main, [page]),
  
}
</script>

<style>

</style>