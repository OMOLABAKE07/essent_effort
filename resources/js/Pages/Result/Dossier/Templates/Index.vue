<template>
  <div class="row">
    <div class="col-md-12" v-if="registration_data.result_sample == 'Sample 2'">
      <PryTemplate :registration_id="registration_data.id"/>
    </div>
    <div class="col-md-12" v-if="registration_data.result_sample == 'Sample 3'">
      <JSTemplate  :registration_id="registration_data.id"/>
    </div>
    <div class="col-md-12" v-if="registration_data.result_sample == 'Sample 4'">
      <SSTemplate  :registration_id="registration_data.id" />
    </div>
  </div>
</template>

<script>
import JSTemplate from "./JSTemplate.vue"
import PryTemplate from "./PryTemplate.vue"
import SSTemplate from "./SSTemplate.vue"
export default {
  props:{
    registration_data: {}
  },
  components:{
    JSTemplate,
    PryTemplate,
    SSTemplate
  },
  methods:{

  },
  mounted(){
    
  }
}
</script>

<style>

</style>