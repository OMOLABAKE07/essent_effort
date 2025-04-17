<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTechnicalScreeningAdmissionScholarshipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tvet_scholarships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tvet_applicant_id')->references('id')->on('screening_test_applicants');

            $table->enum('org_kind', ['federal_govt', 'state_govt', 'local_govt', 'community', 'religious_body', 'private', 'ngo'])->nullable();
            $table->enum('transport_mean', ['boarding', 'walking', 'bus', 'train', 'bicycle', 'motorcycle', 'car', 'tricycle', 'other'])->nullable();
            $table->enum('commute_time_not_boarding', ['<15_mins', '16_30_mins', '31_45_mins', '46_60_mins', '>60_mins'])->nullable();
            $table->enum('had_scholarship', ['yes', 'no'])->nullable();
            $table->integer('scholarship_year')->default(0);
            $table->enum('repeated_class', ['yes', 'no'])->nullable();
            $table->string('support_first_name')->nullable();
            $table->string('support_last_name')->nullable();
            $table->string('support_phone_number')->nullable();
            $table->string('support_address')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('applicant_name')->nullable();
            $table->enum('gurdian_relationship', ['father', 'mother', 'others'])->nullable();
            $table->string('gurdian_phone_no')->nullable();
            $table->string('age_at_last_birthday')->nullable();
            $table->enum('marital_status', ['never_married', 'married', 'widowed', 'separated', 'no_answer'])->nullable();
            $table->enum('has_children', ['yes', 'no'])->nullable();
            $table->integer('child_count')->default(0);
            $table->integer('sister_count')->default(0);
            $table->integer('brother_count')->default(0);
            $table->enum('religion', ['catholic', 'other_christian', 'islam', 'traditional', 'others'])->nullable();
            $table->enum('ethnic', ['igbo', 'yoruba', 'hausa'])->nullable();
            $table->enum('speaking_difficulty', ['no_difficulty  ', 'some_difficulty', 'a_lot', 'cannot', 'dont_know', 'no_answer'])->nullable();
            $table->enum('seeing_difficulty', ['no_difficulty', 'some_difficulty', 'a_lot', 'cannot', 'dont_know', 'no_answer'])->nullable();
            $table->enum('hearing_difficulty', ['no_difficulty', 'some_difficulty', 'a_lot', 'cannot', 'dont_know', 'no_answer'])->nullable();
            $table->enum('walking_difficulty', ['no_difficulty', 'some_difficulty', 'a_lot', 'cannot', 'dont_know', 'no_answer'])->nullable();
            $table->enum('remembering_difficulty', ['no_difficulty', 'some_difficulty', 'a_lot', 'cannot', 'dont_know', 'no_answer'])->nullable();
            $table->string('other_physical_difficulty')->nullable();
            $table->enum('after_school_activity', ['never', 'sometimes', 'often', 'dont_know', 'no_answer'])->nullable();
            $table->enum('party_with_peers', ['never', 'sometimes', 'often', 'dont_know', 'no_answer'])->nullable();
            $table->enum('meet_friends', ['never', 'sometimes', 'often', 'dont_know', 'no_answer'])->nullable();
            $table->enum('community_center', ['never', 'sometimes', 'often', 'dont_know', 'no_answer'])->nullable();
            $table->enum('religious_center', ['never', 'sometimes', 'often', 'dont_know', 'no_answer'])->nullable();
            $table->enum('visit_opposite_sex', ['never', 'sometimes', 'often', 'dont_know', 'no_answer'])->nullable();
            $table->enum('short_term_goal', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('long_term_goal', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('plan_for_goal', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('proud_of_goal', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('prioritize_goal', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('goal_good_for_success', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('goal_good_for_family', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('job_at_25', ['farming', 'business', 'professional', 'armed_forces', 'govt_job', 'private_sector', 'no_work', 'others'])->nullable();
            $table->enum('expect_job', ['yes', 'no'])->nullable();
            $table->enum('desired_education', ['none', 'primary', 'junior_secondary', 'senior_secondary', 'technical_college', 'NCE', 'ND_HND', 'bachelor', 'master', 'doctorate', 'professional', 'dont_know', 'no_answer'])->nullable();
            $table->enum('expect_education', ['yes', 'no', 'dont_know'])->nullable();
            $table->enum('men_work_for_pay', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('girls_as_smart_as_boys', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('mother_tolerate_violence', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('encourage_boys_university', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('girl_sports', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('boys_school_performance', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('women_disagree_with_husband', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('boys_better_leaders', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('father_share_housework', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('solve_problems_immediately', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('get_involved', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('take_action', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('reach_goal_quickly', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('make_ideas_reality', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('seek_learning', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('improve_skills', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('improve_personal_professional', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('respond_to_feedback', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('learn_from_successful', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('manage_anger', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('compromise_disagreements', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('listen_views', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('think_consequences', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('solve_disagreements', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('find_solutions', ['strongly_disagree', 'disagree', 'neutral', 'agree', 'strongly_agree'])->nullable();
            $table->enum('problem_solving', ['strongly_disagree', 'disagree', 'agree', 'strongly_agree'])->nullable();
            $table->enum('relationship_improvement', ['strongly_disagree', 'disagree', 'agree', 'strongly_agree'])->nullable();
            $table->enum('live_with_biological_parent', ['yes', 'no'])->nullable();
            $table->enum('biological_father_live_in_household', ['yes', 'no'])->nullable();
            $table->enum('biological_father_alive', ['yes', 'no'])->nullable();
            $table->string('signature')->nullable();
            $table->string('guardian_signature')->nullable();
            $table->enum('educational_level_biological_father', [
                'none', 'incomplete_primary', 'completed_primary', 'incomplete_jss', 'completed_jss3', 'incomplete_sss', 'completed_sss3',
                'lower_6th_form', 'upper_6th_form', 'teacher_training', 'technical_colleges', 'modern_school', 'nce', 'polytechnic_professional',
                '1st_degree', 'higher_degree', 'quranic', 'integrated_quranic', 'adult_education', 'dont_know'
            ])->nullable();
            $table->enum('industry_of_occupation_father', [
                'agriculture', 'mining', 'manufacturing', 'professional_scientific', 'technical', 'electricity', 'construction', 'transportation',
                'buying_selling', 'financial_services', 'personal_services', 'education', 'health', 'public_administration', 'other',
                'never_worked', 'dont_know', 'dont_want_to_answer'
            ])->nullable();
            $table->enum('biological_mother_live_in_household', ['yes', 'no'])->nullable();
            $table->enum('biological_mother_alive', ['yes', 'no'])->nullable();
            $table->enum('educational_level_biological_mother', [
                'none', 'incomplete_primary', 'completed_primary', 'incomplete_jss', 'completed_jss3', 'incomplete_sss', 'completed_sss3',
                'lower_6th_form', 'upper_6th_form', 'teacher_training', 'technical_colleges', 'modern_school', 'nce', 'polytechnic_professional',
                '1st_degree', 'higher_degree', 'quranic', 'integrated_quranic', 'adult_education', 'dont_know'
            ])->nullable();
            $table->enum('industry_of_occupation_mother', [
                'agriculture', 'mining', 'manufacturing', 'professional_scientific_technical', 'electricity', 'construction', 'transportation',
                'buying_selling', 'financial_services', 'personal_services', 'education', 'health', 'public_administration', 'other_specify',
                'never_worked', 'dont_know', 'dont_want_to_answer'
            ])->nullable();
            $table->enum('access_to_a_mobile_phone', ['yes', 'no'])->nullable();
            $table->enum('access_to_internet', ['yes', 'no'])->nullable();
            $table->string('how_access_to_internet')->nullable();
            $table->string('phone_to_use')->nullable();
            $table->enum('bank_account_in_your_name', ['yes', 'no'])->nullable();
            $table->enum('hear_about_ogstep_tvet_scholarship', ['school', 'community_outreach', 'billboard', 'social_media', 'friends_family', 'others'])->nullable();
            $table->boolean('attestation')->default(false);
            $table->boolean('support_attestation')->default(false);
            $table->enum('is_completed', ['yes', 'no'])->default('no');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('technical_screening_admission_scholarships');
    }
}
