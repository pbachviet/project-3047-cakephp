<?php
declare(strict_types=1);

namespace App\Controller\Admin;


use Cake\Http\Exception\NotFoundException;
use Cake\Mailer\Mailer;
use Cake\I18n\DateTime;

class InquiriesController extends AppController
{
    public function index()
    {
        $this->paginate = [
            'limit' => 15,
            'order' => [
                'inquiry_time' => 'DESC' // newest first
            ]
        ];
        $inquiries = $this->paginate($this->fetchTable('Inquiries'));
        $this->set(compact('inquiries'));
    }

    public function view($id = null)
    {
        if (!$id) {
            throw new NotFoundException(__('Inquiry ID is required.'));
        }

        // ✅ Use named arguments instead of options array
        $inquiry = $this->fetchTable('Inquiries')->get(
            $id,
            contain: ['Users'] // optional
        );

        if (!$inquiry) {
            throw new NotFoundException(__('Inquiry not found.'));
        }

        $this->set(compact('inquiry'));
    }

    public function add()
    {
        $inquiry = $this->fetchTable('Inquiries')->newEmptyEntity();
        if ($this->request->is('post')) {
            $inquiry = $this->fetchTable('Inquiries')->patchEntity(
                $inquiry,
                $this->request->getData()
            );
            if ($this->fetchTable('Inquiries')->save($inquiry)) {
                $this->Flash->success(__('The inquiry has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Unable to add inquiry.'));
        }
        $this->set(compact('inquiry'));
    }

    public function edit($id = null)
    {
        $inquiry = $this->fetchTable('Inquiries')->get($id);
        if ($this->request->is(['post', 'put', 'patch'])) {
            $inquiry = $this->fetchTable('Inquiries')->patchEntity(
                $inquiry,
                $this->request->getData()
            );
            if ($this->fetchTable('Inquiries')->save($inquiry)) {
                $this->Flash->success(__('The inquiry has been updated.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Unable to update inquiry.'));
        }
        $this->set(compact('inquiry'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $inquiry = $this->fetchTable('Inquiries')->get($id);
        if ($this->fetchTable('Inquiries')->delete($inquiry)) {
            $this->Flash->success(__('The inquiry has been deleted.'));
        } else {
            $this->Flash->error(__('Unable to delete inquiry.'));
        }
        return $this->redirect(['action' => 'index']);
    }

    public function reply($id = null)
    {
        $this->request->allowMethod(['post']);
    
        $inquiry = $this->Inquiries->get($id);
    
        $to       = trim((string)$this->request->getData('to'));
        $subject  = trim((string)$this->request->getData('subject'));
        $message  = trim((string)$this->request->getData('message'));
    
        if (empty($to) || empty($subject) || empty($message)) {
            $this->Flash->error(__('Please fill in all required fields.'));
            return $this->redirect(['action' => 'view', $id]);
        }
    
        try {
            $mailer = new \Cake\Mailer\Mailer('default');
            $mailer->setFrom(['saltyandbold@u25s2201.iedev.org' => 'Salty & Bold Admin'])
                   ->setTo($to)
                   ->setSubject($subject)
                   ->deliver($message);
    
            // mark as replied and record timestamp
            $inquiry->replied = true;
            $inquiry->reply_time = new \Cake\I18n\DateTime();
    
            if ($this->Inquiries->save($inquiry)) {
                $this->Flash->success(__('Reply has been sent successfully.'));
            } else {
                $this->Flash->warning(__('Email sent, but failed to update inquiry status.'));
            }
    
        } catch (\Exception $e) {
            $this->Flash->error(__('Failed to send reply: {0}', $e->getMessage()));
        }
    
        return $this->redirect(['action' => 'view', $id]);
    }
}
