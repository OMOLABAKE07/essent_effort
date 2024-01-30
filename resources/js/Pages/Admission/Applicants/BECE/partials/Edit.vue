<template>
<div class="main-card card">
    <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
    />
     <form @submit.prevent="update" enctype="multipart/form-data">
      <div class="card-body">
        <div class="row">
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Surname</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.lname"  required/>
                    </div>
                </div>
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">First Name</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.fname"  required/>
                    </div>
                </div>
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Middle Name</span>
                        </div>
                        <input type="text" class="form-control" v-model="form.mname"  required/>
                    </div>
                </div> 
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Date of birth</span>
                        </div>
                        <input type="date" class="form-control" v-model="form.dob"  required/>
                    </div>
                </div>            
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Gender</span>
                        </div>
                        <select name="" class="form-control custom-select"  v-model="form.gender">
                          <option value="">--Select Gender--</option>
                          <option value="Male">Male</option>
                          <option value="Female">Female</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Address</span>
                        </div>
                        <textarea
                          class="form-control"
                          v-model="form.address"
                          
                        ></textarea>
                    </div>
                </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm" >Update </button>
      </div>
    </form>
</div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
    user: {},
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      form: this.user,
    };
  },
  methods: {
    update() {
      this.loading = true;
      axios
        .post(route("admission.client.bece.edit"), this.form)
        .then((res) => {
            this.closeMe()
            this.$emit('update');
        })
        .catch((err) => {
          this.$swal("Error", 'Network error', "error");
        })
        .finally(() => {
          this.loading = false;
        })
    },
    closeMe() {
      this.my_modal.hide("edit");

    }


  },
};
</script>

<style>
</style>