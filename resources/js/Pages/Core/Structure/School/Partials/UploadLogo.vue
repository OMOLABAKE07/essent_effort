<template>
    <div>
     <form @submit.prevent="UploadSchoolLogo" enctype="multipart/form-data"
       v-if="has_permission('core.structure.school.upload_logo')">
        <VueElementLoading :active="uploadLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row mb-3 mt-3">
            <div class="container text-center">
                <div class="card">
                    <div class="card-body">
                        <ImageUpload :prev_img="school.school_logo" @imgData="getDataImg($event)" />
                    </div>
                </div>
            </div>
        </div>
        <div class="d-block text-right card-footer">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
            <button type="submit" class="btn btn-primary btn-sm" :disabled="img_data == ''">Upload</button>
        </div>
      </form>
      <div class="alert alert-danger" v-else>
        <p>You do not have permission for this</p>
      </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import ImageUpload from '@/Layout/Components/ImageUpload';

export default {
  props: {
    my_modal: Object,
    school: Object,
  },
  components: {
    VueElementLoading,
    ImageUpload
  },
  data: function () {
    return {
      uploadLoading:false,
      img_data: '',
  }},
  methods: {
    UploadSchoolLogo () {
        this.uploadLoading = true;
        axios.post(this.route("core.structure.school.upload_logo", {school_id: this.school.schid  || this.school.id}), {image: this.img_data})
        .then((rs) => {
            toastr.success("Logo  uploaded Successfully");
            this.$emit('school-logo-uploaded');
            this.uploadLoading = false;
            this.closeMe();
        })
        .catch((err) => {
            this.uploadLoading = false;
        })
    },
    getDataImg(data){
        this.img_data = data;
    },
    closeMe() {
      this.my_modal.hide("upload-school-logo");
    },
  }
}
</script>