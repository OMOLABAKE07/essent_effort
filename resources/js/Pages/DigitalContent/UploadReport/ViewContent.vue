<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <b-card class="mb-3 nav-justified" no-body>
            <div class="scroll-area-xl">
                <VueDocPreview :value="doc.content" type="office"/>
            </div>
        </b-card>
        <div class="d-block text-right card-footer" v-if="userType != 'content_creator'">
            <button type="button" class="mr-2 btn btn-link" @click="closeMe">Close</button>
            <button type="button" class="btn btn-primary mr-2" @click="changeStatus('approved')" >Approve</button>
            <button type="button" class="btn btn-danger mr-2" @click="changeStatus('declined')" >Reject</button>
            <a type="button" class="btn btn-warning" :href="doc.content" >Download for Editing</a>
        </div>
    </div>
  </template>

  <script>
  import VueElementLoading from "vue-element-loading";
  import VueDocPreview from 'vue-doc-preview'
  import toastr from "toastr";
  export default {
    components: {
      VueDocPreview,
      VueElementLoading
    },
    props:{
      doc: Object,
      my_modal: Object,
      userType: String
    },
    data(){
      return {
        loading: false,
      }
    },
    methods:{
        changeStatus(status){
            this.$swal({
              icon: "warning",
              title: `${status == 'declined' ? 'Reject Content' : 'Approve Content'}`,
              text: "Are you sure you want to perform this operation?",
              type: "warning",
              showCancelButton: true,
              confirmButtonText: "Yes Continue!",
              cancelButtonText: "No, Exit!",
              cancelButtonColor: "#d92550",
              showCloseButton: true,
              showLoaderOnConfirm: true,
            }).then((result) => {
              if (result.value) {
                this.loading = true;
                axios
                  .post("/digital_content/upload_report/review_content", {
                      type: this.userType, 
                      contentId: this.doc.upload_id,
                      schemeId: this.doc.scheme_of_work_id,
                      status
                    })
                  .then((data) => {
                    toastr["success"]("Content reviewed successfully", "Success");
                    this.closeMe()
                    this.$emit("contentReviewed")
                  })
                  .catch((error) => {
                    this.$swal("Error", "An error occured. Please, try again", "error");
                  })
                  .finally(() => this.loading = false);
              } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
              }
            });
        },
        closeMe() {
            this.my_modal.hide('view-content')
        }
    },
    mounted(){

    }
  }
  </script>

<style>
    .scroll-area-xl {
        height: 600px;
        overflow-x: hidden;
    }
</style>
