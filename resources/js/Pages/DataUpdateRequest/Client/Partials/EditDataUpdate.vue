<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="save" enctype="multipart/form-data">
      <div class="card-header">
        <div class="badge badge-danger float-right ml-auto">
          {{
            details.initial_data.userRecords.userid
              ? details.initial_data.userRecords.userid
              : "_"
          }}
        </div>
      </div>
      <div class="card-body shadow-none">
        <div class="row">
          <div class="col-md-12">
            <div class="row">
              <div class="col-md-4">
                <div class="alert alert-danger">
                  Image must not be more than 1 Mb
                </div>
                <ImageUpload @imgData="getDataImg($event)" class="mb-0" />
                <small
                  class=""
                  style="display: block; color: red"
                  role="alert"
                  v-if="errorMessage.image"
                >
                  Passport is required</small
                >
              </div>
              <div class="col-md-8">
                <div class="row">
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Surname</span>
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        v-model="form.lname"
                        required
                        :disabled="!allowedFields.includes('surname')"
                      />
                    </div>
                  </div>
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">First Name</span>
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        v-model="form.fname"
                        :disabled="!allowedFields.includes('first_name')"
                        required
                      />
                      <!-- <small
              class="mb-2"
              style="display: block; color: red"
              role="alert"
              v-if="errorMessage.image"
              >{{ errorMessage.image[0] }}</small
            > -->
                    </div>
                  </div>
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Middle Name</span>
                      </div>
                      <input
                        type="text"
                        class="form-control"
                        v-model="form.mname"
                        :disabled="!allowedFields.includes('middle_name')"
                        required
                      />
                    </div>
                  </div>
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Date of birth</span>
                      </div>
                      <input
                        type="date"
                        class="form-control"
                        v-model="form.dob"
                        required
                        :disabled="!allowedFields.includes('date_of_birth')"
                      />
                    </div>
                  </div>
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Sex</span>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select"
                        v-model="form.sex"
                        required
                        :disabled="!allowedFields.includes('sex')"
                      >
                        <option value="">--Select Gender--</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Religion</span>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select"
                        v-model="form.religion"
                        required
                        :disabled="!allowedFields.includes('religion')"
                      >
                        <option value="">--Select Religion--</option>
                        <option value="Christianity">Christianity</option>
                        <option value="Islam">Islam</option>
                        <option value="others">Others</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">State of Origin</span>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select"
                        v-model="filters.state_id"
                        @change="fetch_state_lga(filters.state_id)"
                        :disabled="
                          !allowedFields.includes('state_of_origin') &&
                          !allowedFields.includes('lga_of_origin')
                        "
                      >
                        <option value="">--Select state--</option>
                        <option
                          v-for="(state, i) in allStates"
                          :key="i"
                          :value="state.id"
                        >
                          {{ state.stname }}
                        </option>
                      </select>
                    </div>
                    <div class="input-group mt-2">
                      <div class="input-group-prepend">
                        <!-- <span class="input-group-text" v-if="lgaLoading"><i class="fa fa-1x fa-spinner fa-spin"></i></span> -->
                        <span class="input-group-text">LGA of Origin</span>
                      </div>
                      <select
                        name=""
                        class="form-control custom-select"
                        v-model="form.lga_id"
                        required
                        :disabled="
                          !allowedFields.includes('state_of_origin') &&
                          !allowedFields.includes('lga_of_origin')
                        "
                      >
                        <option value="">--Select lga--</option>
                        <option
                          v-for="(lga, i) in state_lgas"
                          :key="i"
                          :value="lga.id"
                        >
                          {{ lga.lganame }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mt-3">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Address</span>
                      </div>
                      <textarea
                        rows="3"
                        class="form-control"
                        v-model="form.address"
                        required
                        :disabled="!allowedFields.includes('address')"
                      ></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="card mx-3 my-3">
            <div class="card-header">Class Information</div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-12 mt-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Class</span>
                    </div>
                    <select
                      name=""
                      class="form-control custom-select"
                      v-model="form.class_programme_id"
                      @change="updateRecord"
                      required
                      :disabled="
                        !allowedFields.includes('class_with_document_upload')
                      "
                    >
                      <option value="">--- Select Class ---</option>
                      <option
                        :value="c.class_programme_id"
                        v-for="(c, i) in classes"
                        :key="i"
                      >
                        {{ c.prog_name }} ({{ c.name }})
                      </option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card mx-3 my-3">
            <div class="card-header">Proof of Data Update</div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <div class="alert alert-info py-3">
                    Valid Extension.
                    <span class="text-danger">pdf*docx*jpeg*png</span>
                  </div>
                  <div class="input-group mt-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Upload Document</span>
                    </div>
                    <input
                      type="file"
                      @change="uploadFile"
                      class="form-control"
                      accept=".docx, .png, .pdf, .jpeg"
                      required
                      :disabled="
                        !allowedFields.includes('class_with_document_upload')
                      "
                    />
                  </div>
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
          Update Data
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import ImageUpload from "@/Layout/Components/ImageUpload";

export default {
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    ImageUpload,
  },
  props: ["current", "my_modal", "details"],
  data() {
    return {
      loading: false,
      form: this.details.initial_data.userRecords,
      schoolcode: "",
      user: { state_of_origin: "" },
      states: [],
      data: {},
      sessionActive: {},
      getLgaLoading: false,
      lgas: [],
      classes: [],
      originalData: {
        userRecords: { class_programme_id: "", class_name: "" },
        relatedClassess: [],
      },
      errorMessage: {},
      state_lgas: {},
      classes: {},
      p_state_lgas: {},
      allStates: {},
      filters: {
        state_id: "",
      },
      check_exist_payment: false,
      check_exist_payment_info: {},
      allowedFields: [],
    };
  },
  methods: {
    uploadFile(e) {
      const file = e.target.files[0];
      this.url = URL.createObjectURL(file);
      let reader = new FileReader();
      reader.onloadend = (e) => {
        let photo = e.target;
        this.form.file = photo.result;
        console.log(this.form.file);
      };
      reader.readAsDataURL(file);
    },
    closeMe() {
      this.$bvModal.hide("edit-data-update");
    },
    getDataImg(data) {
      this.form.image = data;
    },
    updateRecord() {
      const selectedClass = this.classes.find(
        (c) => c.class_programme_id === this.form.class_programme_id
      );

      if (selectedClass) {
        this.form.class_name = selectedClass.name;
      } else {
        this.form.class_name = "";
      }
    },
    async checkPayment() {
      let url = this.route("data_update_request.client.check_payment");
      this.form.lin = this.details.userid;
      await axios
        .post(url, this.form)
        .then((res) => {
          this.check_exist_payment_info = res.data.data;
          console.log(this.check_exist_payment_info, 888);
          
          if (
            this.check_exist_payment_info &&
            this.check_exist_payment_info.data_update_field
          ) {
            this.allowedFields =
              this.check_exist_payment_info.data_update_field.split(",");
          }
        })
        .catch((err) => {})
        .finally(() => {});
    },
    save() {
      this.form.id = this.details.id;
      // this.form.class_name = this.details.initial_data.userRecords.class_name
      this.loading = true;
      this.$swal({
        icon: "info",
        title: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .post(
              this.route("data_update_request.client.change_request_edit"),
              {
                data: this.form,
              }
            )
            .then((res) => {
              toastr.success("Action successful");
              this.closeMe();
            })
            .catch((err) => {
              this.$swal("Error", err.response.data.message, "error");
            })
            .finally(() => {
              this.$emit("fetch");
              this.closeMe();
              this.loading = false;
            });
        } else {
          this.loading = false;
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    getAllStates() {
      this.loading = true;
      axios
        .get(this.route("api.states"))
        .then((res) => {
          this.allStates = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch states, try again later");
        })
        .finally(() => (this.loading = false));
    },

    getSchoolClasses() {
      var url = this.route("data_update_request.client.get_classes", {
        school_id: this.$page.props.auth.school.id,
      });
      axios
        .post(url, {
          current_user_class_programme_id: this.form.user_class_programme_id,
          userid: this.form.id,
        })
        .then((res) => {
          this.classes = res.data;
        })
        .catch((err) => {});
    },

    fetch_state_lga() {
      this.lgaLoading = true;
      axios
        .get(this.route("api.lgas", { id: this.filters.state_id }))
        .then((res) => {
          this.state_lgas = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => (this.lgaLoading = false));
    },
    fetch_states_lga() {
      this.lgaLoading = true;
      axios
        .get(this.route("api.lgas", { id: this.filters.parent_state_id }))
        .then((res) => {
          this.p_state_lgas = res.data;
        })
        .catch((err) => {
          toastr.error("Unable to fetch lga, try again later");
        })
        .finally(() => (this.lgaLoading = false));
    },
  },

  mounted() {
    this.getSchoolClasses();
    this.getAllStates();
    this.checkPayment();
  },
};
</script>

<style></style>
