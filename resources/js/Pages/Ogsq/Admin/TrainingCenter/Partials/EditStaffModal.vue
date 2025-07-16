<template>
  <div>
    <form @submit.prevent="submitForm">
      <div class="modal-body">
        <div class="row">
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label>Surname</label>
              <input type="text" class="form-control" v-model="formData.user.lname" />
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label>First Name</label>
              <input type="text" class="form-control" v-model="formData.user.fname" />
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label>Middle Name</label>
              <input type="text" class="form-control" v-model="formData.user.mname" />
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label>Email</label>
              <input type="email" class="form-control" v-model="formData.user.email" />
            </div>
          </div>
           <div class="col-md-4 mb-3">
            <div class="form-group">
              <label>Phone</label>
              <input type="text" class="form-control" v-model="formData.user.phone" />
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label>Position</label>
              <select class="form-control" v-model="formData.position">
                <option value="">-- Select Position --</option>
                <option value="manager">Manager</option>
                <option value="facilitator">Facilitator</option>
              </select>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label>Qualification</label>
              <input type="text" class="form-control" v-model="formData.qualification" />
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="form-group">
              <label>Staff Category</label>
              <select class="form-control" v-model="formData.staff_category">
                <option value="general_staff">General staff</option>
                <option value="manager_ceo">Manager / CEO</option>
                <option value="trainer">Trainer</option>
                <option value="qa_assessor">Quality Assurance Assessor</option>
                <option value="iqam">Internal Quality Assurance Manager</option>
                <option value="secretary">Secretary</option>
              </select>
            </div>
          </div>
          
          <div class="col-md-12">
             <hr/>
             <h6>Upload New Documents (optional)</h6>
             <p class="text-danger">Uploading a new file will replace the existing one.</p>
          </div>

          <div class="col-md-6 mb-3">
             <div class="form-group">
                <label>CV</label>
                <input type="file" class="form-control-file" @change="handleFileUpload('cv', $event)">
             </div>
          </div>
           <div class="col-md-6 mb-3">
             <div class="form-group">
                <label>Highest Degree</label>
                <input type="file" class="form-control-file" @change="handleFileUpload('highest_degree', $event)">
             </div>
          </div>
           <div class="col-md-6 mb-3">
             <div class="form-group">
                <label>Employment Letter</label>
                <input type="file" class="form-control-file" @change="handleFileUpload('employment_letter', $event)">
             </div>
          </div>
           <div class="col-md-6 mb-3">
             <div class="form-group">
                <label>Previous Work Experience</label>
                <input type="file" class="form-control-file" @change="handleFileUpload('previous_work_exprience', $event)">
             </div>
          </div>

           <div v-if="formData.staff_category === 'manager_ceo'" class="col-md-6 mb-3">
             <div class="form-group">
                <label>CAC Certificate</label>
                <input type="file" class="form-control-file" @change="handleFileUpload('cac_certificate', $event)">
             </div>
          </div>
           <div v-if="formData.staff_category === 'trainer'" class="col-md-6 mb-3">
             <div class="form-group">
                <label>Level 1 QAA Certificate</label>
                <input type="file" class="form-control-file" @change="handleFileUpload('level1_qaa_certificate', $event)">
             </div>
          </div>
           <div v-if="formData.staff_category === 'qa_assessor'" class="col-md-6 mb-3">
             <div class="form-group">
                <label>Level 3 QAA Certificate</label>
                <input type="file" class="form-control-file" @change="handleFileUpload('level3_qaa_certificate', $event)">
             </div>
          </div>
           <div v-if="formData.staff_category === 'iqam'" class="col-md-6 mb-3">
             <div class="form-group">
                <label>IQAM Certificate</label>
                <input type="file" class="form-control-file" @change="handleFileUpload('iqam_certificate', $event)">
             </div>
          </div>

        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" @click="$emit('close')">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";

export default {
  props: ['staff'],
  data() {
    return {
      formData: JSON.parse(JSON.stringify(this.staff)), // Deep copy to avoid mutating prop
      files: {},
    }
  },
  methods: {
    handleFileUpload(field, event) {
      this.files[field] = event.target.files[0];
    },
    submitForm() {
      const payload = new FormData();
      
      // Append form data
      payload.append('id', this.formData.id);
      payload.append('user_id', this.formData.user.id);
      payload.append('fname', this.formData.user.fname);
      payload.append('lname', this.formData.user.lname);
      payload.append('mname', this.formData.user.mname);
      payload.append('email', this.formData.user.email);
      payload.append('phone', this.formData.user.phone);
      payload.append('position', this.formData.position);
      payload.append('qualification', this.formData.qualification);
      payload.append('staff_category', this.formData.staff_category);

      // Append files
      for (const key in this.files) {
        if (this.files[key]) {
          payload.append(key, this.files[key]);
        }
      }

      axios.post('/ogsq/training_center/staff/update', payload, {
        headers: {
          'Content-Type': 'multipart/form-data'
        }
      })
      .then(response => {
        toastr.success(response.data.message);
        this.$emit('staff-updated', response.data.staff);
      })
      .catch(error => {
        toastr.error('An error occurred while updating the staff information.');
        console.error(error);
      });
    }
  },
   watch: {
    staff: {
      handler(newVal) {
        this.formData = JSON.parse(JSON.stringify(newVal));
        this.files = {};
      },
      deep: true,
      immediate: true,
    }
  }
}
</script> 