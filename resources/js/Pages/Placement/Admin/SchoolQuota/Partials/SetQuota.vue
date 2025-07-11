<template>
    <div>
     <form @submit.prevent="setQuota" enctype="multipart/form-data">
        <VueElementLoading :active="instLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row">
            <div class="container text-center">
                <!-- <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Session</span>
                  </div>
                  <select required class="form-control custom-select" v-model="ses_id">
                      <option value="">-- Select -- </option>
                      <option v-for="ses_term in session" :key="ses_term.id"
                          :value="ses_term.id">{{ses_term.session_name}}
                      </option>
                  </select>
                </div> -->
                <div class="my-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"> Quota</span>
                        </div>
                        <input
                            type="number"
                            class="form-control"
                            v-model="quota"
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
    session: Array,
    selected_session: Number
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
      form: this.school,
      ses_id:'',
      quota:'',
  }},
  methods: {

    setQuota(){
      this.instLoading=true;
      let payload ={
        quota: this.quota,
        school_id: this.school.id,
        ses_id:this.selected_session
      }
      axios
      .post(this.route('placements.admin.quota.store'), payload)
      .then((res) => {
        this.closeMe('set-quota')
        this.$emit('quota-created')
        toastr.success("School Quota Set successfully")
      })
      .catch((err) => {
        toastr.error(err.response.data.message)

        // this.$swal("Error", "Network Issue.Pls try again ", "error");
      })
      .finally(() => {

        this.instLoading = false
      })
    },

    closeMe() {
      this.my_modal.hide("set-quota");
    },
  },
  created(){
    if(this.form.placement_quotas.length) {
      // this.form.placement_quotas=[{}]
      this.quota=this.form.placement_quotas[0].quota;
    }
    this.ses_id = this.selected_session
  }


}
</script>
