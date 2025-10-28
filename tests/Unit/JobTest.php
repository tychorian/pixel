<?php

use App\Models\Job;


test('a job belongs to an employer', function () {
    //Arrange the World
    $employer = App\Models\Employer::factory()->create();

    $job = App\Models\Job::factory()->create([
        'employer_id'=>$employer->id,
    ]);
    
    //Act
    expect($job->employer->is($employer))->toBeTrue();
    
    //Assert
    // expect(true)->toBeTrue();

});

test('a job can have tags', function () {
    //AAA
    $job = Job::factory()->create();
    $job->tag('Drug, Top');
    expect($job->tags)->tohaveCount(1);
});