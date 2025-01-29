<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form>
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 mt-2 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Sector Name</span>
              </div>
              <input
                placeholder="Input Sector Name"
                type="text"
                class="form-control"
                v-model="form.sector"
              />
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Qualification Name</span>
              </div>
              <input
                placeholder="Input Qualification Name"
                type="text"
                class="form-control"
                v-model="newQualification"
              />
              <div class="input-group-append">
                <button
                  class="btn btn-primary"
                  type="button"
                  @click.prevent="addQualification()"
                  :disabled="newQualification == ''"
                >
                  Add
                </button>
              </div>
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th width="5%">#</th>
                    <th width="30%">Qualification Name</th>
                    <th width="25%">Levels</th>
                    <th width="22%" class="text-center">Actions</th>
                  </tr>
                </thead>
                <tbody v-if="form.qualification.length > 0">
                  <tr v-for="(qua, index) in form.qualification" :key="index">
                    <td class="text-center">{{ index + 1 }}</td>
                    <td>{{ qua.qualification_name }}</td>
                    <td>
                      <span v-if="qua.levels.length > 0">
                        <span
                          v-for="(level, levIndex) in qua.levels"
                          :key="levIndex"
                        >
                          {{ level }}
                          <span v-if="levIndex < qua.levels.length - 1"
                            >,
                          </span>
                        </span>
                      </span>
                      <span v-else class="badge badge-info"
                        >No Level Attached</span
                      >
                    </td>
                    <td class="text-center">
                      <button
                        class="btn btn-alternate btn-sm mx-2"
                        type="button"
                        @click.prevent="
                          setCurrent(qua, index);
                          $bvModal.show(`create-skill_lvl` + index);
                        "
                      >
                        <i class="pe-7s-plus mr-2"></i> Level
                      </button>
                      <button
                        class="btn btn-danger btn-sm mx-2"
                        @click="removeQualification(index)"
                      >
                        Remove
                      </button>
                    </td>
                  </tr>
                </tbody>
                <tbody v-else>
                  <tr>
                    <td colspan="4" class="alert alert-danger text-center">
                      No schedule available
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">
          Create Skill Area
        </button>
      </div>
    </form>
    <b-modal
      id="create-skill_lvl"
      size="lg"
      hide-footer
      title="Add Qualification Level"
    >
      <Level :my_modal="this.$bvModal" />
    </b-modal>
  </div>
</template>
    <script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import VueElementLoading from "vue-element-loading";
import Level from "./Level.vue";

export default {
  components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    Level,
  },
  props: ["my_modal"],
  data() {
    return {
      form: {
        qualification: [],
      },
      sts: false,
      loading: false,
      filters: {},
      newQualification: "",
      errorMessage: {},
    };
  },
  methods: {
    createGuardian() {
      this.loading = true;
      let url = this.route("core.users.parents.add_guardian");

      axios
        .post(url, form_data)
        .then((res) => {
          this.closeMe();
          toastr.success(res.data.messsage);
          this.$emit("skill_created");
        })
        .catch((err) => {
          toastr.error("Unable to create...");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    setCurrent(qua, index) {
      this.currentQualification = qua;
      this.currentQualificationIndex = index;
    },
    closeMe() {
      this.my_modal.hide("create-skill_qua");
    },
    addQualification() {
      this.form.qualification.push({
        qualification_name: this.newQualification,
        levels: [],
      });
      this.newQualification = "";
    },
  },
  mounted() {},
};
</script>
    