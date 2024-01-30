<template>
  <div class="main-card card">
    <form @submit.prevent="create" >
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body px-5">
        <!-- <div class="alert alert-danger" v-if="errorMsg != ''">
          <li v-if="errorMsg.hasOwnProperty('school_abbreviation')">{{errorMsg.school_abbreviation[0]}}</li>
          <h6>{{ errorMsg }}</h6>
        </div> -->
        <div class="row" v-if="data.userid">
          <div class="col-12 alert mb-4 alert-info">
            <b>Note</b>
            <h5>A Unique School Abbreviation or Acronym or Short-name is required
                to generate a profile address for each School on the MOEST Platform.
                Kindly change as appropriate, if error is returned that the abbreviation has
                been used by another school in the State. </h5>
            <!-- <p>See <a href="">http://moest.ogunstate.gov.ng</a> for more information</p> -->
          </div>
          <div class="input-group">
            <div class="input-group-append">
              <div class="input-group-text">
                Abbreviation
              </div>
            </div>
            <input v-model="form.school_abbreviation" @keyup="checkSpecialCharacters(form.school_abbreviation)" type="text" class="form-control" name="" id="">
             <div class="input-group-prepend">
              <div class="input-group-text">
                https://{{form.school_abbreviation}}.moest.ogunstate.gov.ng
              </div>
            </div>
          </div>
          <small v-if="duplicateEntry !=''" class="text-danger">
            {{duplicateEntry}}
          </small>
          <p v-if="specialCharacterError" class="text-danger mt-1">
            Special characters such as !, @, #, $, %, ^, &, *, (, ) etc. are not
            allowed in school abbreviation
          </p>
        </div>
        <div v-else class="text-center alert alert-info shadow-sm">
          <h3>School admin not set.  </h3>
          <button class="mt-3 btn btn-info" @click="$bvModal.show('school-admin');closeMe">Create</button>
        </div>
      </div>
      <div v-if="data.userid" class="d-block text-right card-footer col-md-12">
        <button
          type="button"
          class="mr-2 btn btn-link btn-sm"
          @click="closeMe"
        >
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm" :disabled="specialCharacterError || duplicateEntry !=''">
          Create
        </button>
      </div>
    </form>

      <!-- <b-modal
        id="school-admin"
        hide-footer
        title="Manage School Admin"
        size="lg"
      >
        <SchoolAdminUser
          :my_modal="my_modal"
          :school="data"
          @school-admin-detached="handle"
        />
      </b-modal> -->
  </div>

</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import SchoolAdminUser from '../Admin/Index'

export default {
  props: ['my_modal', 'data'],
  components: {
    VuePerfectScrollbar,
    VueElementLoading,SchoolAdminUser,
  },
  data() {
    return {
      loading: false,
      form: {},
      duplicateEntry:'',
      specialCharacterError: false,
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("abbreviation_form");
    },
    handle(){
      this.closeMe();
      this.$emit('abbr-created')
    },
    checkSpecialCharacters(string) {
        let format = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/? ]+/;

        if(format.test(string)){
            this.specialCharacterError = true;
        } else {
            this.specialCharacterError = false;
        }
    },
    create() {
      if(!this.form.school_abbreviation || this.form.school_abbreviation=="") return toastr.error("School abbreviation cannot be null")
       this.$swal({
        icon: 'warning',
        title: 'Create Moest Profile',
        html: 'Are you sure \"' + this.form.school_abbreviation + '\" is the abbreviation you want to set for your school <br> <b>Note: This action is irreversible</b>',
        text: 'Please note, this action is irreversable ',
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes Continue!',
        cancelButtonText: 'No, Exit!',
        cancelButtonColor: '#d92550',
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading=true;
          let payload = {
            id: this.data.schid,
            schoolDetails: this.data,
            school_abbreviation: this.form.school_abbreviation,
          }
          axios
            .post(this.route('core.structure.school.create-abbreviation'), payload)
            .then((res) => {
                toastr.success("Abbreviation Created Successfully");
                this.closeMe();
                this.$emit("abbr-created");
                this.loading = false;

            })
            .catch((err) => {
              if(err.response.status ==405) {
                this.duplicateEntry = "Duplicate entry detected, School abbreviation already exist."
                return
              }
              if(err.response.status ==420) {
                this.$swal("Error", "Error creating moest profle. Close the Modal and try again", "error");
                return
              }
              this.errorMsg = err.response.data.errors
              this.$swal("Error", err.response.data.message, "error");
              this.loading = false;

            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal('Cancelled', 'Operation Cancelled', 'info')
          this.loading = false
        }
      });

    },
  },
  mounted() {

  },
};
</script>

<style>
</style>
