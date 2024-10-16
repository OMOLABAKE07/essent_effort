<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="createBatch">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Name:</span>
              </div>
              <input type="text" class="form-control" v-model="form.name">
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
              </div>
              <select class="form-control custom-select" v-model="form.status">
                <option value="">-- choose --</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Is Current</span>
              </div>
              <select class="form-control custom-select" v-model="form.is_current">
                <option value="">-- choose --</option>
                <option value="yes">Yes</option>
                <option value="no">No</option>
              </select>
            </div>
          </div>

        </div>
      </div>

      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" :disabled="loading">
          <span v-if="loading">Saving...</span>
          <span v-else>Save</span>
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import VueMask from 'v-mask';
import moment from "moment"
export default {
  props: {
    my_modal: Object,
    sessions : {},
  },
  components: {
    VueMask,
    VueElementLoading,
    toastr

  },
  data: () => ({
    batches: [],
    errors:null,
    loading: false,
    form: {
      name: '',
      status: '',
      is_current:''
    }
   
  }),

  methods: {
    createBatch(){
        this.loading = true;
      axios.post(route('ogun_teach.admin.setup.create-setup'), this.form)
          .then(res=>{
            toastr['success'](res.data.message)
            this.$emit('batch-created', res.data.batch);

            this.closeMe();
            this.$inertia.visit('/ogun_teach/admin/setup');
          }).catch(err=>{
            this.loading = false;
            toastr['error'](err.response.data.message)
          })
    },

    closeMe() {
      this.my_modal.hide("create-card");
    },
  },

  mounted () {
  }
};
</script>

<style>
</style>
