<template>
    <div>
     <form @submit.prevent="setQuota" enctype="multipart/form-data">
        <VueElementLoading :active="instLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row">
            <div class="container text-center">
                <div class="my-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"> Quota</span>
                        </div>
                        <input
                            type="number"
                            class="form-control"
                            v-model="form.quota"
                            required
                        />
                    </div>
                </div>
                <div>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"> Cut Off Mark</span>
                        </div>
                        <input
                            type="number"
                            class="form-control"
                            v-model="form.cut_off_mark"
                            required
                        />
                    </div>
                </div>
            </div>
        </div>
        <div class="d-block text-right card-footer">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
            <button type="submit" class="btn btn-primary btn-sm">Set Quota</button>
        </div>
      </form>



  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import ImageUpload from '@/Layout/Components/ImageUpload';

export default {
  props: {
    my_modal: Object,
    school:Object,
  },
  components: {
    VueElementLoading,
    ImageUpload
  },
  layout: (h, page) => h(Main, [page]),
  
  data: function () {
    return {
      instLoading:false,
      img_data: '',
      form: {},
  }},
  methods: {
    
    setQuota(data){
          axios
        .post(this.route('core.structure.school.quota'), {
          filters: filters,
        })
        .then((res) => {
          this.school_analytics = res.data.data
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false
          this.analytics_loading = false
        })
    },

    closeMe() {
      this.my_modal.hide("set-quota");
    },
  },
  mounted(){
  }

  
}
</script>
