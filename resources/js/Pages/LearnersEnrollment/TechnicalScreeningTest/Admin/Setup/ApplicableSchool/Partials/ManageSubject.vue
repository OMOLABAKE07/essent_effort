<template>
  <div class="main-card card">
    <form @submit.prevent="attach">
      <VueElementLoading
        :active="loading"
        :text="loading_text"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="row mb-3">
              <div
                class="col-md-3 mb-2"
                v-for="subject in subjects"
                :key="subject.id"
              >
                <div class="form-check-inline form-lab mb-3">
                  <label
                    class="form-check-label text-capitalize"
                    :for="subject.id + `key${subject.id}`"
                  >
                    <input
                      type="checkbox"
                      class="form-check-input"
                      v-model="selectedSubjects"
                      :value="subject.id"
                      :id="subject.id + `key${subject.id}`"
                      :checked="subject.is_mapped"
                    />
                    {{ subject.subject_name }}
                    <div
                      class="widget-subheading text-info font-italic"
                      style="font-size: 8px; padding-left: 20px"
                    >
                      {{ subject.subject_code }}
                    </div>
                  </label>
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
          Attach Subject
        </button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";
export default {
  props: {
    my_modal: Object,
    current_data: {},
  },
  components: {
    VueMask,
    VueElementLoading,
    toastr,
  },
  data: () => ({
    errors: null,
    errorMsg: {},
    loading: false,
    loading_text: "",
    form: {},
    subjects: {},
    selectedSubjects: [], // Initialize an empty array to hold selected subjects
    search: "", // If you are using this for your computed property
  }),

  methods: {
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("manage_school_subject");
    },
    getAllSubject() {
      this.loading = true;
      axios
        .get(
          this.route(
            "learners_enrollment.technical_screening_test.get_all_subject"
          ),
          {
            params: { school_id: this.current_data.id },
          }
        )
        .then((res) => {
          this.subjects = res.data.data;
          this.selectedSubjects = this.subjects
            .filter((subject) => subject.is_mapped)
            .map((subject) => subject.id);
          this.loading = false;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Data", "error");
          this.loading = false;
        });
    },
    attach() {
      this.APloading = true;
      axios({
        method: "post",
        url: this.route(
          "learners_enrollment.technical_screening_test.map_tech_school_to_subject"
        ),
        data: {
          subjectIds: this.selectedSubjects,
          school_id: this.current_data.id,
        },
      })
        .then((res) => {
          this.APloading = false;
          toastr.success("Success", "Success");
          this.closeMe();
        })
        .catch((err) => {
          this.APloading = false;
          toastr.error("Error", "Unable to process the request");
        });
    },
  },

  mounted() {
    this.getAllSubject();
  },
  computed: {
    filteredSubjects() {
      return this.subjects.filter((subj) => {
        return subj.subject_name.toLowerCase().match(this.search.toLowerCase());
      });
    },
  },
};
</script>

<style>
</style>
