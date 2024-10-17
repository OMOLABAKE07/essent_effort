<template>
  <div class="main-card card">
    <form @submit.prevent="submitData" enctype="multipart/form-data">
      <div class="card-body">
        <VueElementLoading
          :active="instLoading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="row">
          <input type="hidden" v-model="form.school_code" />
          <div class="col-md-8 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text"> School Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.school_name"
                disabled
              />
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Year Founded</span>
              </div>
              <!-- min="1800"
              max="2099" -->
              <input
                type="text"
                class="form-control"
                placeholder="Enter Year"
                v-model="form.year_founded"
              />
            </div>
          </div>

          <div class="col-md-5 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Principal In Charge</span>
              </div>
              <input
                type="text"
                class="form-control"
                disabled
                v-model="form.principal_incharge"
              />
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Total No. Teacher</span>
              </div>
              <input
                type="number"
                class="form-control"
                v-model="form.total_no_of_teacher"
                disabled
              />
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Total No. Student(s)</span>
              </div>
              <input
                type="number"
                class="form-control"
                v-model="form.total_no_of_students"
                disabled
              />
            </div>
          </div>

          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Total No. Male</span>
              </div>
              <input
                type="number"
                class="form-control"
                v-model="form.total_no_of_male"
                disabled
              />
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Total No. Female</span>
              </div>
              <input
                type="number"
                class="form-control"
                v-model="form.total_no_of_female"
                disabled
              />
            </div>
          </div>
          <div class="col-md-3 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Capacity</span>
              </div>
              <input
                type="number"
                class="form-control"
                v-model="form.school_capacity"
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Address</span>
              </div>
              <textarea v-model="form.address" class="form-control"> </textarea>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Brief History</span>
              </div>
              <textarea v-model="form.brief_history" class="form-control">
              </textarea>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Mission</span>
              </div>
              <textarea v-model="form.school_mission" class="form-control">
              </textarea>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Vision</span>
              </div>
              <textarea v-model="form.school_vision" class="form-control">
              </textarea>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Recent Accomplishment</span>
              </div>
              <textarea
                v-model="form.recent_accomplishments"
                class="form-control"
              >
              </textarea>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Development Plan</span>
              </div>
              <textarea v-model="form.developmental_plan" class="form-control">
              </textarea>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Safety And Security</span>
              </div>
              <textarea v-model="form.safety_and_security" class="form-control">
              </textarea>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Extra Circular Focus</span>
              </div>
              <textarea
                v-model="form.extra_curricular_focus"
                class="form-control"
              >
              </textarea>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Feedback and Contact</span>
              </div>
              <textarea
                v-model="form.feedback_and_contact"
                class="form-control"
              >
              </textarea>
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text"
                  >Describe The Relationship Between the teachers in school and
                  learners</span
                >
              </div>
              <textarea
                v-model="form.teacher_learner_relationship"
                class="form-control"
              >
              </textarea>
            </div>
          </div>
          <!--  -->
          <div class="col-md-12 mb-3">
            <div class="alert alert-info">
              <p>You are require to upload the school frontView</p>
              <b>
                Choose Your Files
                <small class="text-danger">(select multiple)</small>
              </b>
              <!-- <input
                type="file"
                multiple
                accept="image/*"
                ref="frontViewImages"
                @change="onChange6"
              /> -->
              <input
                type="file"
                accept="image/*"
                ref="frontViewImages"
                @change="onChange6"
                :disabled="imagesArray6.length >= 4"
              />
              <br /><br />
              <!-- <button type="button" class="btn btn-sm btn-primary">
                Upoad Pictures
              </button> -->
            </div>
          </div>
          <div
            class="col-md-3 mb-3"
            v-for="(picture, index) in imagesArray6"
            :key="'frt_' + index"
          >
            <div class="card">
              <div class="card-body">
                <img
                  :src="picture"
                  :alt="'frt-' + index"
                  width="100px"
                  height="100px"
                  class="w-100 img-fluid img-thumbnail rounded fixed-img"
                />
                <div class="d-flex justify-content-between align-items-center">
                  <button
                    type="button"
                    class="btn btn-sm btn-danger mr-2"
                    @click="removeImage6(index)"
                  >
                    Remove
                  </button>

                  <label class="btn btn-sm btn-primary mt-2">
                    Change File
                    <input
                      type="file"
                      accept="image/*"
                      @change="replaceImage6($event, index)"
                      class="d-none"
                    />
                  </label>
                </div>
              </div>
            </div>
          </div>
          <!--  -->

          <div class="col-md-12 mb-3">
            <div class="alert alert-info">
              <p>
                You are require to upload the 4 Hostel Facilities Images Only
              </p>
              <b>
                Choose Your Files
                <small class="text-danger">(select multiple)</small>
              </b>
              <input
                type="file"
                multiple
                accept="image/*"
                ref="hostelFacilityImages"
                @change="onChange"
              />
              <br /><br />
              <!-- <button type="button" class="btn btn-sm btn-primary">
                Upoad Pictures
              </button> -->
            </div>
          </div>
          <div
            class="col-md-3 mb-3"
            v-for="(picture, index) in imagesArray"
            :key="'hfi_' + index"
          >
            <div class="card">
              <div class="card-body">
                <img
                  :src="picture"
                  :alt="'img-' + index"
                  width="100px"
                  height="100px"
                  class="w-100 img-fluid img-thumbnail rounded fixed-img"
                />
                <div class="d-flex justify-content-between align-items-center">
                  <button
                    type="button"
                    class="btn btn-sm btn-danger mr-2"
                    @click="removeImage(index)"
                  >
                    Remove
                  </button>

                  <label class="btn btn-sm btn-primary mt-2">
                    Change File
                    <input
                      type="file"
                      accept="image/*"
                      @change="
                        replaceImage($event, index, 'hostel_facilities_images')
                      "
                      class="d-none"
                    />
                  </label>
                </div>
              </div>
            </div>
          </div>
          <!--  -->
          <div class="col-md-12 mb-3">
            <div class="alert alert-info">
              <p>You are require to upload the 4 Facilities Images Only</p>
              <b>
                Choose Your Files
                <small class="text-danger">(select multiple)</small>
              </b>
              <input
                type="file"
                multiple
                accept="image/*"
                ref="facilityImages"
                @change="onChange5"
              />
              <br /><br />
              <!-- <button type="button" class="btn btn-sm btn-primary">
                Upoad Pictures
              </button> -->
            </div>
          </div>
          <div
            class="col-md-3 mb-3"
            v-for="(picture, index) in imagesArray5"
            :key="'fi_' + index"
          >
            <div class="card">
              <div class="card-body">
                <img
                  :src="picture"
                  :alt="'img-' + index"
                  width="100px"
                  height="100px"
                  class="w-100 h-50 img-fluid img-thumbnail rounded fixed-img"
                />
                <div class="d-flex justify-content-between align-items-center">
                  <button
                    type="button"
                    class="btn btn-sm btn-danger mr-2"
                    @click="removeImage5(index)"
                  >
                    Remove
                  </button>

                  <label class="btn btn-sm btn-primary mt-2">
                    Change File
                    <input
                      type="file"
                      accept="image/*"
                      @change="
                        replaceImage5($event, index, 'facilities_images')
                      "
                      class="d-none"
                    />
                  </label>
                </div>
              </div>
            </div>
          </div>
          <!--  -->

          <div class="col-md-12 mb-3">
            <div class="alert alert-info">
              <p>You are require to upload the 4 Learners Image Only</p>
              <b>
                Choose Your Files
                <small class="text-danger">(select multiple)</small>
              </b>
              <input
                type="file"
                multiple
                accept="image/*"
                ref="learnersImages"
                @change="onChange2"
              />
              <br /><br />
              <!-- <button type="button" class="btn btn-sm btn-primary">
                Upoad Pictures
              </button> -->
            </div>
          </div>
          <div
            class="col-md-3 mb-3"
            v-for="(picture, index) in imagesArray2"
            :key="'li_' + index"
          >
            <div class="card">
              <div class="card-body">
                <img
                  :src="picture"
                  :alt="'img2-' + index"
                  width="100px"
                  height="100px"
                  class="w-100 h-50 img-fluid img-thumbnail rounded fixed-img"
                />
                <div class="d-flex justify-content-between align-items-center">
                  <button
                    type="button"
                    class="btn btn-sm btn-danger mr-2"
                    @click="removeImage2(index)"
                  >
                    Remove
                  </button>

                  <label class="btn btn-sm btn-primary mt-2">
                    Change File
                    <input
                      type="file"
                      accept="image/*"
                      @change="replaceImage2($event, index)"
                      class="d-none"
                    />
                  </label>
                </div>
              </div>
            </div>
          </div>
          <!--  -->
          <div class="col-md-12 mb-3">
            <div class="alert alert-info">
              <p>You are require to upload the 4 School View Image(s) Only</p>
              <b>
                Choose Your Files
                <small class="text-danger">(select multiple)</small>
              </b>
              <input
                type="file"
                multiple
                accept="image/*"
                ref="schoolViewsImages"
                @change="onChange3"
              />
              <br /><br />
              <!-- <button type="button" class="btn btn-sm btn-primary">
                Upoad Pictures
              </button> -->
            </div>
          </div>
          <div
            class="col-md-3 mb-3"
            v-for="(picture, index) in imagesArray3"
            :key="'svi_' + index"
          >
            <div class="card">
              <div class="card-body">
                <img
                  :src="picture"
                  :alt="'img2-' + index"
                  width="100px"
                  height="100px"
                  class="w-100 h-50 img-fluid img-thumbnail rounded fixed-img"
                />
                <div class="d-flex justify-content-between align-items-center">
                  <button
                    type="button"
                    class="btn btn-sm btn-danger mr-2"
                    @click="removeImage3(index)"
                  >
                    Remove
                  </button>

                  <label class="btn btn-sm btn-primary mt-2">
                    Change File
                    <input
                      type="file"
                      accept="image/*"
                      @change="replaceImage3($event, index)"
                      class="d-none"
                    />
                  </label>
                </div>
              </div>
            </div>
          </div>

          <!--  -->
          <div class="col-md-12 mb-3">
            <div class="alert alert-info">
              <p>
                You are require to upload the 4 Club Voluntary Image(s) Only
              </p>
              <b>
                Choose Your Files
                <small class="text-danger">(select multiple)</small>
              </b>
              <input
                type="file"
                multiple
                accept="image/*"
                ref="clubVoluntaryImages"
                @change="onChange4"
              />
              <br /><br />
              <!-- <button type="button" class="btn btn-sm btn-primary">
                Upoad Pictures
              </button> -->
            </div>
          </div>
          <div
            class="col-md-3 mb-3"
            v-for="(picture, index) in imagesArray4"
            :key="'cvi_' + index"
          >
            <div class="card">
              <div class="card-body">
                <img
                  :src="picture"
                  :alt="'img2-' + index"
                  width="100px"
                  height="100px"
                  class="w-100 h-50 img-fluid img-thumbnail rounded fixed-img"
                />
                <div class="d-flex justify-content-between align-items-center">
                  <button
                    type="button"
                    class="btn btn-sm btn-danger mr-2"
                    @click="removeImage4(index)"
                  >
                    Remove
                  </button>

                  <label class="btn btn-sm btn-primary mt-2">
                    Change File
                    <input
                      type="file"
                      accept="image/*"
                      @change="replaceImage4($event, index)"
                      class="d-none"
                    />
                  </label>
                </div>
              </div>
            </div>
          </div>

          <!--  -->
        </div>
        <div class="d-block text-right card-footer">
          <button
            type="button"
            class="mr-2 btn btn-link btn-sm"
            @click="closeMe"
          >
            Cancel
          </button>
          <button type="submit" class="btn btn-primary btn-sm">Submit</button>
        </div>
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
    school: Object,
  },
  components: {
    VueElementLoading,
    ImageUpload,
  },
  layout: (h, page) => h(Main, [page]),

  data() {
    return {
      instLoading: false,
      img_data: "",
      form: this.school,
      imagesArray: [],
      imagesArray2: [],
      imagesArray3: [],
      imagesArray4: [],
      imagesArray5: [],
      imagesArray6: [],
    };
  },
  methods: {
    onChange(event) {
      const files = event.target.files;
      this.imagesArray = [];

      if (files.length > 4) {
        toastr.error("You can only upload 4 images.");

        const limitedFiles = Array.from(files).slice(0, 4);

        for (let i = 0; i < limitedFiles.length; i++) {
          const file = limitedFiles[i];
          const reader = new FileReader();

          reader.onload = (e) => {
            this.imagesArray.push(e.target.result);
          };

          reader.readAsDataURL(file);
        }
      } else {
        for (let i = 0; i < files.length; i++) {
          const file = files[i];
          const reader = new FileReader();

          reader.onload = (e) => {
            this.imagesArray.push(e.target.result);
          };

          reader.readAsDataURL(file);
        }
      }
    },
    onChange2(event) {
      const files = event.target.files;
      this.imagesArray2 = [];
      if (files.length > 4) {
        toastr.error("You can only upload 4 images.");

        const limitedFiles = Array.from(files).slice(0, 4);

        for (let i = 0; i < limitedFiles.length; i++) {
          const file = limitedFiles[i];
          const reader = new FileReader();

          reader.onload = (e) => {
            this.imagesArray2.push(e.target.result);
          };

          reader.readAsDataURL(file);
        }
      } else {
        for (let i = 0; i < files.length; i++) {
          const file = files[i];
          const reader = new FileReader();

          reader.onload = (e) => {
            this.imagesArray2.push(e.target.result);
          };

          reader.readAsDataURL(file);
        }
      }
    },
    onChange3(event) {
      const files = event.target.files;
      this.imagesArray3 = [];

      if (files.length > 4) {
        toastr.error("You can only upload 4 images.");

        const limitedFiles = Array.from(files).slice(0, 4);

        for (let i = 0; i < limitedFiles.length; i++) {
          const file = limitedFiles[i];
          const reader = new FileReader();

          reader.onload = (e) => {
            this.imagesArray3.push(e.target.result);
          };

          reader.readAsDataURL(file);
        }
      } else {
        for (let i = 0; i < files.length; i++) {
          const file = files[i];
          const reader = new FileReader();

          reader.onload = (e) => {
            this.imagesArray3.push(e.target.result);
          };

          reader.readAsDataURL(file);
        }
      }
    },
    onChange4(event) {
      const files = event.target.files;
      this.imagesArray4 = [];

      if (files.length > 4) {
        toastr.error("You can only upload 4 images.");

        const limitedFiles = Array.from(files).slice(0, 4);

        for (let i = 0; i < limitedFiles.length; i++) {
          const file = limitedFiles[i];
          const reader = new FileReader();

          reader.onload = (e) => {
            this.imagesArray4.push(e.target.result);
          };

          reader.readAsDataURL(file);
        }
      } else {
        for (let i = 0; i < files.length; i++) {
          const file = files[i];
          const reader = new FileReader();

          reader.onload = (e) => {
            this.imagesArray4.push(e.target.result);
          };

          reader.readAsDataURL(file);
        }
      }
    },
    onChange5(event) {
      const files = event.target.files;
      this.imagesArray5 = [];
      if (files.length > 4) {
        toastr.error("You can only upload 4 images.");

        const limitedFiles = Array.from(files).slice(0, 4);

        for (let i = 0; i < limitedFiles.length; i++) {
          const file = limitedFiles[i];
          const reader = new FileReader();

          reader.onload = (e) => {
            this.imagesArray5.push(e.target.result);
          };

          reader.readAsDataURL(file);
        }
      } else {
        for (let i = 0; i < files.length; i++) {
          const file = files[i];
          const reader = new FileReader();

          reader.onload = (e) => {
            this.imagesArray5.push(e.target.result);
          };

          reader.readAsDataURL(file);
        }
      }
    },
    // onChange6(event) {
    //   const files = event.target.files;
    //   this.imagesArray6 = [];

    //   if (files.length > 1) {
    //     toastr.error("You can only upload 1 images.");

    //     const limitedFiles = Array.from(files).slice(0, 1);

    //     for (let i = 0; i < limitedFiles.length; i++) {
    //       const file = limitedFiles[i];
    //       const reader = new FileReader();

    //       reader.onload = (e) => {
    //         this.imagesArray6.push(e.target.result);
    //       };

    //       reader.readAsDataURL(file);
    //     }
    //   } else {
    //     for (let i = 0; i < files.length; i++) {
    //       const file = files[i];
    //       const reader = new FileReader();

    //       reader.onload = (e) => {
    //         this.imagesArray6.push(e.target.result);
    //       };

    //       reader.readAsDataURL(file);
    //     }
    //   }
    // },
    onChange6(event) {
      const file = event.target.files[0]; // Allow only one file at a time
      if (this.imagesArray6.length >= 4) {
        toastr.error("You can only upload up to 4 images.");
        return;
      }

      if (file) {
        const reader = new FileReader();

        reader.onload = (e) => {
          this.imagesArray6.push(e.target.result);
        };

        reader.readAsDataURL(file);
      }
    },

    removeImage(index) {
      this.imagesArray.splice(index, 1);
      const formData = new FormData();

      formData.append("req_coulmn", "hostel_facilities_images");
      formData.append("arrIndex", index);
      formData.append("school_id", this.form.school_id);
      formData.append("school_code", this.form.school_code);

      axios
        .post(route("flagship.admin.removeFile"), formData)
        .then((res) => {
          if (res.data.status) {
            toastr.success(res.data.message);
            this.$emit("manage");
          }
        })
        .catch((err) => {
          console.log(err);
        })
        .finally(() => {});
    },
    removeImage2(index) {
      this.imagesArray2.splice(index, 1);
      const formData = new FormData();

      formData.append("req_coulmn", "learners_images");
      formData.append("arrIndex", index);
      formData.append("school_id", this.form.school_id);
      formData.append("school_code", this.form.school_code);

      axios
        .post(route("flagship.admin.removeFile"), formData)
        .then((res) => {
          if (res.data.status) {
            toastr.success(res.data.message);
            this.$emit("manage");
          }
        })
        .catch((err) => {
          console.log(err);
        })
        .finally(() => {});
    },
    removeImage3(index) {
      this.imagesArray3.splice(index, 1);
      const formData = new FormData();

      formData.append("req_coulmn", "school_views_images");
      formData.append("arrIndex", index);
      formData.append("school_id", this.form.school_id);
      formData.append("school_code", this.form.school_code);

      axios
        .post(route("flagship.admin.removeFile"), formData)
        .then((res) => {
          if (res.data.status) {
            toastr.success(res.data.message);
            this.$emit("manage");
          }
        })
        .catch((err) => {
          console.log(err);
        })
        .finally(() => {});
    },

    removeImage4(index) {
      this.imagesArray4.splice(index, 1);
      const formData = new FormData();

      formData.append("req_coulmn", "club_voluntary_images");
      formData.append("arrIndex", index);
      formData.append("school_id", this.form.school_id);
      formData.append("school_code", this.form.school_code);

      axios
        .post(route("flagship.admin.removeFile"), formData)
        .then((res) => {
          if (res.data.status) {
            toastr.success(res.data.message);
            this.$emit("manage");
          }
        })
        .catch((err) => {
          console.log(err);
        })
        .finally(() => {});
    },

    removeImage5(index) {
      this.imagesArray5.splice(index, 1);
      const formData = new FormData();

      formData.append("req_coulmn", "facilities_images");
      formData.append("arrIndex", index);
      formData.append("school_id", this.form.school_id);
      formData.append("school_code", this.form.school_code);

      axios
        .post(route("flagship.admin.removeFile"), formData)
        .then((res) => {
          if (res.data.status) {
            toastr.success(res.data.message);
            this.$emit("manage");
          }
        })
        .catch((err) => {
          console.log(err);
        })
        .finally(() => {});
    },
    removeImage6(index) {
      this.imagesArray6.splice(index, 1);
      const formData = new FormData();

      formData.append("req_coulmn", "front_view_images");
      formData.append("arrIndex", index);
      formData.append("school_id", this.form.school_id);
      formData.append("school_code", this.form.school_code);

      axios
        .post(route("flagship.admin.removeFile"), formData)
        .then((res) => {
          if (res.data.status) {
            toastr.success(res.data.message);
            this.$emit("manage");
          }
        })
        .catch((err) => {
          console.log(err);
        })
        .finally(() => {});
    },

    replaceImage(event, index) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();

        reader.onload = (e) => {
          this.imagesArray.splice(index, 1, e.target.result);
        };

        reader.readAsDataURL(file);

        const formData = new FormData();

        formData.append("hostel_facilities_image", file);
        formData.append("arrIndex", index);
        formData.append("school_id", this.form.school_id);
        formData.append("school_code", this.form.school_code);

        axios
          .post(route("flagship.admin.change_file"), formData)
          .then((res) => {
            if (res.data.status) {
              toastr.success(res.data.message);
              this.$emit("manage");
              // this.closeMe();
            }

            //   this.reloadPage();
          })
          .catch((err) => {
            console.log(err);
          })
          .finally(() => {
            //   this.$inertia.reload();
          });
      }
    },
    replaceImage2(event, index) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();

        reader.onload = (e) => {
          this.imagesArray2.splice(index, 1, e.target.result);
        };

        reader.readAsDataURL(file);

        const formData = new FormData();

        formData.append("learners_image", file);
        formData.append("arrIndex", index);
        formData.append("school_id", this.form.school_id);
        formData.append("school_code", this.form.school_code);

        axios
          .post(route("flagship.admin.change_file"), formData)
          .then((res) => {
            if (res.data.status) {
              toastr.success(res.data.message);
              this.$emit("manage");
              // this.closeMe();
            }

            //   this.reloadPage();
          })
          .catch((err) => {
            console.log(err);
          })
          .finally(() => {
            //   this.$inertia.reload();
          });
      }
    },
    replaceImage3(event, index) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();

        reader.onload = (e) => {
          this.imagesArray3.splice(index, 1, e.target.result);
        };

        reader.readAsDataURL(file);
        const formData = new FormData();

        formData.append("school_views_image", file);
        formData.append("arrIndex", index);
        formData.append("school_id", this.form.school_id);
        formData.append("school_code", this.form.school_code);

        axios
          .post(route("flagship.admin.change_file"), formData)
          .then((res) => {
            if (res.data.status) {
              toastr.success(res.data.message);
              this.$emit("manage");
              // this.closeMe();
            }

            //   this.reloadPage();
          })
          .catch((err) => {
            console.log(err);
          })
          .finally(() => {
            //   this.$inertia.reload();
          });
      }
    },
    replaceImage4(event, index) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();

        reader.onload = (e) => {
          this.imagesArray4.splice(index, 1, e.target.result);
        };

        reader.readAsDataURL(file);
        const formData = new FormData();

        formData.append("club_voluntary_image", file);
        formData.append("arrIndex", index);
        formData.append("school_id", this.form.school_id);
        formData.append("school_code", this.form.school_code);

        axios
          .post(route("flagship.admin.change_file"), formData)
          .then((res) => {
            if (res.data.status) {
              toastr.success(res.data.message);
              this.$emit("manage");
              // this.closeMe();
            }

            //   this.reloadPage();
          })
          .catch((err) => {
            console.log(err);
          })
          .finally(() => {
            //   this.$inertia.reload();
          });
      }
    },
    replaceImage5(event, index) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();

        reader.onload = (e) => {
          this.imagesArray5.splice(index, 1, e.target.result);
        };

        reader.readAsDataURL(file);

        const formData = new FormData();

        formData.append("learners_image", file);
        formData.append("arrIndex", index);
        formData.append("school_id", this.form.school_id);
        formData.append("school_code", this.form.school_code);

        axios
          .post(route("flagship.admin.change_file"), formData)
          .then((res) => {
            if (res.data.status) {
              toastr.success(res.data.message);
              this.$emit("manage");
              // this.closeMe();
            }
          })
          .catch((err) => {
            console.log(err);
          })
          .finally(() => {});
      }
    },
    replaceImage6(event, index) {
      const file = event.target.files[0];
      if (file) {
        const reader = new FileReader();

        reader.onload = (e) => {
          this.imagesArray6.splice(index, 1, e.target.result);
        };

        reader.readAsDataURL(file);

        const formData = new FormData();

        formData.append("front_view_image", file);
        formData.append("arrIndex", index);
        formData.append("school_id", this.form.school_id);
        formData.append("school_code", this.form.school_code);

        axios
          .post(route("flagship.admin.change_file"), formData)
          .then((res) => {
            if (res.data.status) {
              toastr.success(res.data.message);
              this.$emit("manage");
              // this.closeMe();
            }
          })
          .catch((err) => {
            console.log(err);
          })
          .finally(() => {});
      }
    },

    submitData() {
      const formData = new FormData();
      if (
        this.$refs.facilityImages &&
        this.$refs.facilityImages.files.length > 0
      ) {
        for (let i = 0; i < this.$refs.facilityImages.files.length; i++) {
          formData.append(
            "facilities_images[]",
            this.$refs.facilityImages.files[i]
          );
        }
      }

      if (
        this.$refs.hostelFacilityImages &&
        this.$refs.hostelFacilityImages.files.length > 0
      ) {
        for (let i = 0; i < this.$refs.hostelFacilityImages.files.length; i++) {
          formData.append(
            "hostel_facilities_images[]",
            this.$refs.hostelFacilityImages.files[i]
          );
        }
      }

      // Append files (for learners images)
      if (
        this.$refs.learnersImages &&
        this.$refs.learnersImages.files.length > 0
      ) {
        for (let i = 0; i < this.$refs.learnersImages.files.length; i++) {
          formData.append(
            "learners_images[]",
            this.$refs.learnersImages.files[i]
          );
        }
      }
      if (
        this.$refs.schoolViewsImages &&
        this.$refs.schoolViewsImages.files.length > 0
      ) {
        for (let i = 0; i < this.$refs.schoolViewsImages.files.length; i++) {
          formData.append(
            "school_views_images[]",
            this.$refs.schoolViewsImages.files[i]
          );
        }
      }
      if (
        this.$refs.clubVoluntaryImages &&
        this.$refs.clubVoluntaryImages.files.length > 0
      ) {
        for (let i = 0; i < this.$refs.clubVoluntaryImages.files.length; i++) {
          formData.append(
            "club_voluntary_images[]",
            this.$refs.clubVoluntaryImages.files[i]
          );
        }
      }
      if (
        this.$refs.frontViewImages &&
        this.$refs.frontViewImages.files.length > 0
      ) {
        for (let i = 0; i < this.$refs.frontViewImages.files.length; i++) {
          formData.append(
            "front_view_images[]",
            this.$refs.frontViewImages.files[i]
          );
        }
      }

      formData.append("feedback_and_contact", this.form.feedback_and_contact);
      formData.append(
        "teacher_learner_relationship",
        this.form.teacher_learner_relationship
      );

      formData.append("school_name", this.form.school_name);
      formData.append("school_address", this.form.address);
      formData.append("school_id", this.form.school_id);
      formData.append("school_code", this.form.school_code);
      formData.append("year_founded", this.form.year_founded);
      formData.append("total_no_of_teacher", this.form.total_no_of_teacher);
      formData.append("principal_incharge", this.form.principal_incharge);
      formData.append("school_mission", this.form.school_mission);
      formData.append("school_vision", this.form.school_vision);
      formData.append("brief_history", this.form.brief_history);
      formData.append("school_capacity", this.form.school_capacity);
      formData.append("total_no_of_students", this.form.total_no_of_students);
      formData.append("total_no_of_male", this.form.total_no_of_male);
      formData.append("total_no_of_female", this.form.total_no_of_female);
      formData.append(
        "recent_accomplishments",
        this.form.recent_accomplishments
      );
      formData.append("developmental_plan", this.form.developmental_plan);
      formData.append("safety_and_security", this.form.safety_and_security);
      formData.append(
        "extra_curricular_focus",
        this.form.extra_curricular_focus
      );

      axios
        .post(route("flagship.admin.submit_data"), formData)
        .then((res) => {
          // return console.log(res.data, 3333);
          if (res.data.status) {
            toastr.success("Pictures Uploaded Successfully");
            this.$emit("manage");
            this.closeMe();
          }

          //   this.reloadPage();
        })
        .catch((err) => {
          console.log(err);
        })
        .finally(() => {
          //   this.$inertia.reload();
        });
    },

    closeMe() {
      this.my_modal.hide("manage");
    },
  },
  mounted() {
    const hostelImages = JSON.parse(this.form.hostel_facilities_images);
    const facilityImages = JSON.parse(this.form.facilities_images);
    const learnerImages = JSON.parse(this.form.learners_images);
    const schoolViewImages = JSON.parse(this.form.school_views_images);
    const clubVoluntaryImages = JSON.parse(this.form.club_voluntary_images);
    const frontViewImages = JSON.parse(this.form.front_view_images);

    if (Array.isArray(hostelImages)) {
      for (let i = 0; i < hostelImages.length; i++) {
        this.imagesArray.push(hostelImages[i]);
      }
    }

    if (Array.isArray(facilityImages)) {
      for (let i = 0; i < facilityImages.length; i++) {
        this.imagesArray5.push(facilityImages[i]);
      }
    }

    if (Array.isArray(learnerImages)) {
      for (let i = 0; i < learnerImages.length; i++) {
        this.imagesArray2.push(learnerImages[i]);
      }
    }

    if (Array.isArray(schoolViewImages)) {
      for (let i = 0; i < schoolViewImages.length; i++) {
        this.imagesArray3.push(schoolViewImages[i]);
      }
    }

    if (Array.isArray(clubVoluntaryImages)) {
      for (let i = 0; i < clubVoluntaryImages.length; i++) {
        this.imagesArray4.push(clubVoluntaryImages[i]);
      }
    }
    if (Array.isArray(frontViewImages)) {
      for (let i = 0; i < frontViewImages.length; i++) {
        this.imagesArray6.push(frontViewImages[i]);
      }
    }
  },
};
</script>
<style scoped>
.fixed-img {
  /* width: 100px !important; */
  height: 200px !important;
  object-fit: contain !important;
}
</style>
