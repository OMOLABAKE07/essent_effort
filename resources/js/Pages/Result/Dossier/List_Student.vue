<template>
  <div class="card">
    <div class="card-header">
      <div class="card-title">Student Result</div>
    </div>
    <div class="card-body">
      
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";

export default {
  components: {
    VueElementLoading,
    Spinner,
    toastr,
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
    
  },
  mounted(){
    
  },
  layout: (h, page) => h(Main, [page]),
  
}
</script>

<style>

</style>