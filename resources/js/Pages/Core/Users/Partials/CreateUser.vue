<template>
  <div class="main-card card">
    <form @submit.prevent="createUser">
      <div class="card-body">
        <div class="row">
          <div class="col-md-4">
            <ImageUpload @imgData="getDataImg($event)" />
          </div>
          <div class="col-md-8">
            <div class="row">
              <div class="col-md-12 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Surname</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.lname"
                    required
                  />
                </div>
              </div>
              <div class="col-md-12 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">First Name</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.fname"
                    required
                  />
                </div>
              </div>
              <div class="col-md-12 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Other Name</span>
                  </div>
                  <input
                    type="text"
                    class="form-control"
                    v-model="form.mname"
                    required
                  />
                </div>
              </div>
              <div class="col-md-12 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Email</span>
                  </div>
                  <input
                    type="email"
                    class="form-control"
                    v-model="form.email"
                    required
                  />
                </div>
              </div>
              <div class="col-md-12 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">User Type</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    required=""
                    v-model="form.user_type_id"
                  >
                    <option value="">--Select User Type--</option>
                    <option
                      v-for="(utype, index) in userType.data"
                      :key="index"
                      :value="utype.id"
                    >
                      {{ utype.user_type_name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-12 mt-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Gender</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    required=""
                    v-model="form.sex"
                  >
                    <option value="">--Select Gender--</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">
          Create User Account
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
export default {
  props: {
    my_modal: Object,
    userType: Object,
  },
  components: {
    VueMask,
    ImageUpload,
  },
  data: () => ({
    session_details: {
      name: "",
      status: "",
    },
    form: {},
    errors: null,
  }),

  methods: {
    createUser() {
      this.loading = true;
      axios
        .post(route("core.users.store"), this.form)
        .then((res) => {
          this.loading = false;
          toastr.success("User Created Successfully");
          this.$inertia.visit("/core/users");
        })
        .catch((err) => {
          this.loading = false;
        });
    },
    getDataImg(data) {
      this.form.image = data;
    },
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("create-student");
    },
  },

  mounted() {
    this.form.image =
      "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848";
  },
};
</script>

<style>
</style>
