@extends('admin.app')
@section('content')
    <div class="page-head">
        <div>
            <h2>Task <em>board</em></h2>
            <p>Plan the work behind your listings, inquiries and website.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btnx btnx-ghost" id="resetDemo"><i class="bi bi-arrow-repeat"></i> Reset demo</button>
            <button class="btnx js-add"><i class="bi bi-plus-lg"></i> Add task</button>
        </div>
    </div>

    <div class="tabs-x mb-3" id="tabs" role="tablist">
        <button class="tab-x active" data-tab="all">All <b>0</b></button>
        <button class="tab-x" data-tab="todo">To do <b>0</b></button>
        <button class="tab-x" data-tab="progress">In progress <b>0</b></button>
        <button class="tab-x" data-tab="review">In review <b>0</b></button>
        <button class="tab-x" data-tab="done">Done <b>0</b></button>
    </div>

    <div class="cardx mb-3" style="padding:18px">
        <div class="filters">
            <div class="fld f-search"><label class="lbl" for="q">Search</label>
                <div class="in-wrap"><i class="bi bi-search"></i><input class="in" id="q" type="search"
                        placeholder="Search tasks..." autocomplete="off"></div>
            </div>
            <div class="fld "><label class="lbl" for="fPriority">Priority</label><select id="fPriority" data-cselect>
                    <option value="">All priorities</option>
                    <option value="high" data-dot="#c0463f">High</option>
                    <option value="medium" data-dot="#d9902f">Medium</option>
                    <option value="low" data-dot="#5f8f96">Low</option>
                </select></div>
            <div class="fld "><label class="lbl" for="fProject">Project</label><select id="fProject" data-cselect>
                    <option value="">All projects</option>
                    <option value="Listings" data-icon="bi-house-door">Listings</option>
                    <option value="Inquiries" data-icon="bi-chat-dots">Inquiries</option>
                    <option value="Website" data-icon="bi-globe2">Website</option>
                    <option value="Marketing" data-icon="bi-megaphone">Marketing</option>
                </select></div>
            <div class="fld "><label class="lbl" for="fAssignee">Assignee</label><select id="fAssignee" data-cselect
                    multiple data-placeholder="Anyone">
                    <option value="sk" data-av="SK" data-avc="1">Sahil Khan</option>
                    <option value="mb" data-av="MB" data-avc="0">Maya Brooks</option>
                    <option value="rp" data-av="RP" data-avc="2">Ravi Patel</option>
                    <option value="ec" data-av="EC" data-avc="3">Emma Cole</option>
                </select></div>
            <div class="fld "><label class="lbl" for="fDue">Due</label><select id="fDue" data-cselect>
                    <option value="">Any date</option>
                    <option value="overdue" data-icon="bi-exclamation-circle">Overdue</option>
                    <option value="today" data-icon="bi-calendar-event">Due today</option>
                    <option value="week" data-icon="bi-calendar-week">Next 7 days</option>
                    <option value="none" data-icon="bi-dash-circle">No due date</option>
                </select></div>
            <div class="fld "><label class="lbl" for="fSort">Sort by</label><select id="fSort" data-cselect>
                    <option value="due">Due date</option>
                    <option value="priority">Priority</option>
                    <option value="newest">Newest first</option>
                </select></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <span class="small-x muted"><b id="resultCount" style="color:var(--c-navy)">0 tasks</b> <button type="button"
                    class="btnx btnx-ghost btnx-sm ms-2" id="clearFilters" style="display:none"><i
                        class="bi bi-x-lg"></i> Clear filters</button></span>
            <div class="view-toggle" id="viewToggle" role="group" aria-label="View"><button class="active"
                    data-view="list" aria-label="List view"><i class="bi bi-list-ul"></i></button><button
                    data-view="board" aria-label="Board view"><i class="bi bi-kanban"></i></button></div>
        </div>
    </div>

    <div id="taskArea">
        <div id="viewList" class="cardx list-card">
            <div class="t-head" id="listHead">
                <span></span><span>Task</span><span>Assignees</span><span>Priority</span><span>Status</span><span>Due</span><span></span>
            </div>
            <div id="rows"></div>
        </div>
        <div id="viewBoard" class="board" style="display:none"></div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('admin/js/tasks.js') }}"></script>
@endpush
