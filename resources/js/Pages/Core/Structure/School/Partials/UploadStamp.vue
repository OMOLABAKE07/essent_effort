<template>
    <div>
     <form @submit.prevent="uploadSig" enctype="multipart/form-data">
        <VueElementLoading :active="instLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row mb-3 mt-3">
            <div class="container text-center">
                <div class="card">
                    <div class="card-body">
                        <ImageUpload  @imgData="getDataImg($event)" />

                    </div>
                </div>

            </div>
        </div>
        <div class="d-block text-right card-footer">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
            <button type="submit" class="btn btn-primary btn-sm" :disabled="img_data == ''">Upload</button>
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
  }},
  methods: {
    uploadSig () {
        this.instLoading = true;
        let url = this.route("core.structure.school.upload_stamp", {school_id: this.school.id});

        let payload = {
            image: this.img_data,
        };

        axios.post(url, payload)
        .then(({ data }) => {
            this.$emit('uploaded');
            this.instLoading = false;
            this.closeMe();
        })
        .catch((err) => {
            this.instLoading = false;
        })
    },
    getDataImg(data){
        
        this.img_data = data;
    },
    closeMe() {
      this.my_modal.hide("upload_signature");
    },
  },
  mounted(){
  }

  
}
</script>
