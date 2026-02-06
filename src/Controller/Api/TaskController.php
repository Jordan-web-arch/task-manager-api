<?php

namespace App\Controller\Api;

use App\Entity\Task;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api')]
final class TaskController extends AbstractController
{
    // Base /api route
    #[Route('', name: 'api_home', methods: ['GET'])]
    public function home(EntityManagerInterface $em): JsonResponse
    {
        // Option 1: Return all tasks when visiting /api
        $tasks = $em->getRepository(Task::class)->findAll();
        return $this->json($tasks);

        // Option 2 (optional): Just return a welcome message
        // return $this->json(['message' => 'Task Manager API is working']);
    }

    // Get all tasks (same as above, but also works at /api/tasks)
    #[Route('/tasks', name: 'api_tasks_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): JsonResponse
    {
        $tasks = $em->getRepository(Task::class)->findAll();
        return $this->json($tasks);
    }

    // Create a new task
    #[Route('/tasks', name: 'api_tasks_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['title'])) {
            return $this->json(['error' => 'Title is required'], 400);
        }

        $task = new Task();
        $task->setTitle($data['title']);
        $task->setDescription($data['description'] ?? null);
        $task->setStatus($data['status'] ?? 'pending');
        $task->setCreatedAt(new \DateTime());

        $em->persist($task);
        $em->flush();

        return $this->json($task, 201);
    }
}
