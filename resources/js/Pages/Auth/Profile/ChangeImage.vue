<template>
  <div>
    <form @submit.prevent="updateProfilePic" enctype="multipart/form-data">
      <VueElementLoading
        :active="instLoading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="row mb-3 mt-3">
        <div class="container text-center">
          <div class="card">
            <div class="card-body">
              <ImageUpload :prev_img="user.img" @imgData="getDataImg($event)" />
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button
          type="submit"
          class="btn btn-primary btn-sm"
          :disabled="img_data == ''"
        >
          Update
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import ImageUpload from "@/Layout/Components/ImageUpload";

export default {
  props: {
    my_modal: Object,
    user: Object,
  },
  components: {
    VueElementLoading,
    ImageUpload,
  },
  layout: (h, page) => h(Main, [page]),

  data: function () {
    return {
      instLoading: false,
      img_data: "",
    };
  },
  methods: {
    updateProfilePic() {
      this.instLoading = true;
      let url = this.route("updatePicture");

      let payload = {
        id: this.user.id,
        prev_img: this.user.img,
        image: this.img_data,
        type: this.user.type,
      };
      axios
        .post(url, payload)
        .then(({ data }) => {
          this.$emit("changeImg");
          console.log(data, 32);
          // this.$emit("imageUploaded");

          this.instLoading = false;
          this.closeMe();
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          this.instLoading = false;
        })
        .finally(() => {
          this.instLoading = false;
        });
    },
    getDataImg(data) {
      this.img_data = data;
    },
    closeMe() {
      this.my_modal.hide("change-pic");
      // this.getPaginatedStudents();
      // this.reloadPage();
    },
  },
};
</script>
