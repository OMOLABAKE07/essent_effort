<template>
  <div class="main-card card">
    <form @submit.prevent="changeSchool">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
       
        <div class="row">
        <div
            class="col-md-12 mb-3"
        >
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">School LGA</span>
            </div>
            <select
                class="form-control custom-select"
                v-model="filters.lga"
                @change="
                getSchool(filters);
                "
            >
                <option value="">--Choose LGA--</option>
                <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                {{ lga.lganame }}
                </option>
            </select>
            </div>
        </div>
        <div
            class="col-md-12 mb-3"
        >
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">School category</span>
            </div>
            <select
                class="form-control custom-select"
                v-model="filters.categories"
                @change="
                getSchool(filters);
                "
            >
                <option value="">--Choose--</option>
                <option value="public">Public</option>
                <option value="private">Private</option>
            </select>
            </div>
        </div>
        <div
            class="col-md-12 mb-3"
        >
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">School type</span>
            </div>
            <select
                class="form-control custom-select"
                v-model="filters.school_type"
                @change="
                getSchool(filters);
                "
            >
                <option value="">--Choose--</option>
                <option
                v-for="sch_t in school_type"
                :value="sch_t.id"
                :key="sch_t.id"
                >
                {{ sch_t.type }}
                </option>
            </select>
            </div>
        </div>
        <div 
          class="col-md-12 mb-2"
        >
            <div
                class="col-md-12 mb-2"
            >
                <v-select
                label="school_name"
                v-model="filters.school_id"
                :options="schools"
                ></v-select>
            </div>
        </div>
         
          <div class="d-block text-right card-footer col-md-12">
            <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click="closeMe"
            >
              Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm">
              Change School
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import vSelect from "vue-select";
export default {
  props: {
    my_modal: Object,
    data : Object | Array,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "v-select": vSelect,
  },
  data() {
    return {
      loading: false,
      form_visibity: true,
      form: {},
      schools: {},
      filters: {},
      lgas: {},
      lga: {},
      school_type: {},
      errorMsg: ''
      
    };
  },
  methods: {
     getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
       fetchMoestLgas() {
      axios.get(this.route("api.get_moest_lga")).then((res) => {
        this.lgas = res.data;
      });
    },

     getSchool(filters = null) {
        if(filters.categories && filters.lga && filters.school_type){
            this.loading = true;
        let uri = this.route("core.structure.school.get");
        axios
            .post(uri, { filters: filters })
            .then((res) => {
            this.schools = res.data.data;
            })
            .catch((err) => {})
            .finally(() => {
            this.loading = false;
            });
        }
      
    },
    changeSchool(){
        this.loading = true
        this.form.filters = this.filters;
        axios
        .post(route('core.structure.school.change_school', {form_number : this.data.form_number}), this.form)
        .then((res) => {
          toastr["success"]("School Changed Successfully", "Success");
          this.$emit('schoolChanged');
          this. closeMe(); 
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => { this.loading = false })
    },
    closeMe() {
      this.my_modal.hide("change-school");
      },
    },
    mounted () {
      this.getSchoolType()
      this.fetchMoestLgas()
      this.form = this.data
    }

 
};
</script>

<style>
</style>
