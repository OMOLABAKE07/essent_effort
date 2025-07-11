<template>
    <div class="main-card card">
        <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
       <div class="card-body">
                <div class="col-md-12 my-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Reason</span>
                    </div>
                    <textarea
                      rows="5"
                      class="form-control"
                      v-model="reason"
                      disabled
                    ></textarea>
                  </div>
                </div>
              </div>
              <div class="d-block text-right card-footer">
                <button
                  type="button"
                  class="mr-2 btn btn-sm float-right"
                  @click="closerej()"
                >
                  Cancel
                </button>
              </div>
    </div>
  </template>
  
  <script>
  import toastr from "toastr";
  import VuePerfectScrollbar from "vue-perfect-scrollbar";
  import VueElementLoading from "vue-element-loading";
  import VueMask from "v-mask";
  import ImageUpload from "@/Layout/Components/ImageUpload";
  export default {
    //   props: {
    //     my_modal: Object,
    //     session_id:Number
    //   },
    props: ["my_modal", "session_id", "form",'reason'],
    components: {
      VuePerfectScrollbar,
      VueElementLoading,
      VueMask,
      ImageUpload,
    },
    data() {
      return {
        loading: false,
        student: this.form,
        resemblance: [],
        classes: {},
        filters: {
          state_id: "",
        },
        sch_code: null,
        state_lgas: {},
        allStates: {},
        checkboxChecked: false,
        errorMessage: {},
        clicked: false,
      };
    },
    methods: {
        closerej() {
      this.my_modal.hide("view-reason");
    }
    }
}
  </script>
  
  <style></style>
  