<template>
  <div class="main-card card">
      <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
        />
    <form @submit.prevent="changeSchool" v-if="has_permission('core.users.teachers.change_school')">
      <div class="card-body">
        <div class="row">
          <div
            class="col-md-12 mt-3"
          >
          <div class="alert alert-info">
            <h5 class="text-muted">Select school for {{data.lname + ' ' + data.fname+ ' ' + data.mname}}</h5>

          </div>
            <div class="row">
              <div class="col-md-12 my-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School LGA</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="school_select.lga"
                    @change="getSchool(school_select)"
                  >
                    <option value="">--Choose LGA--</option>
                    <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                      {{ lga.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-12 my-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Category</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="school_select.school_category"
                    @change="getSchool(school_select)"
                  >
                    <option value="">--Choose --</option>
                    <option
                      value="public"
                    >
                      Public
                    </option>
                     <option
                      value="private"
                    >
                      Private
                    </option>
                  </select>
                </div>
              </div>
                <div class="col-md-12 my-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Type</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="school_select.school_type"
                    @change="getSchool(school_select)"
                  >
                    <option value="">--Choose --</option>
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

              <div class="col-md-12 my-3">
                <v-select
                  label="school_name"
                  v-model="school_select.school_id"
                  :options="schools" 
                  :required="true"
                ></v-select>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button
          type="submit"
          class="btn btn-primary btn-sm"
        >
          Change School
        </button>
      </div>
    </form>
    <div class="alert alert-danger" v-else>
      <p>You do not have permission for this</p>
    </div>
  </div>
</template>
<script>
import VueMask from 'v-mask'
import toastr from 'toastr'
import ImageUpload from '@/Layout/Components/ImageUpload'
import VueElementLoading from 'vue-element-loading'
import vSelect from 'vue-select'

export default {
  components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
    'v-select': vSelect,
  },
  props: ['my_modal', 'data', 'school_type'],
  data() {
    return {
      form: {},
      selected: {},
      lgas: [],
      sch_n: '',
      sts: false,
      getClassesLoading: false,
      school_select: {
          school_id : {},
          teacher_id : this.data.user_id
      },
      schools: [],
      loading: false,
    }
  },
  methods: {
    changeSchool() {
      let url = this.route('core.users.teachers.change_school')
      this.loading = true
      axios
        .post(url, this.school_select)
        .then((res) => {
            this.$emit('school-changed')
          this.closeMe()
          toastr.success('Teacher\'s School changed Successfully')
        })
        .catch((err) => {
          toastr.error('Unable to change school')
        })
        .finally(() => {
          this.loading = false
        })
    },
    
    getDataImg(data) {
      this.form.image = data
    },

    closeMe() {
      this.my_modal.hide('change-school')
    },

    fetchMoestLgas() {
      axios.get(this.route('api.get_moest_lga')).then((res) => {
        this.lgas = res.data
      })
    },

    getSchool(filters = null) {
      this.loading = true
      axios
        .post(this.route('core.structure.school.get'), { filters: filters })
        .then((res) => {
          this.schools = res.data.data
        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false
        })
    },

  
  },
  mounted() {
    this.fetchMoestLgas()
  },
}
</script>
